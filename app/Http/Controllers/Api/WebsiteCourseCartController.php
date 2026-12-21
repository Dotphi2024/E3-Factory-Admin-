<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\WebsiteCourseCart;
use App\Models\WebsiteCourseOrder;
use App\Models\WebsiteCourseOrderItem;
use App\Services\RazorpayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class WebsiteCourseCartController extends Controller
{
    protected RazorpayService $razorpayService;

    public function __construct(RazorpayService $razorpayService)
    {
        $this->razorpayService = $razorpayService;
    }

    /**
     * Add a website course to the cart.
     * POST /api/cart/add
     */
    public function addToCart(Request $request)
    {
        $courseId = $request->input('course_id', $request->input('website_course_id'));
        $request->merge(['course_id' => $courseId]);

        $validator = Validator::make($request->all(), [
            'course_id' => 'required|integer|exists:courses,id',
            'cart_token' => 'nullable|string|max:100',
            'quantity' => 'nullable|integer|min:1|max:50',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->getMessageBag()->first(),
            ], 400);
        }

        $course = Course::where('is_active', 1)->find($courseId);
        if (!$course) {
            return response()->json([
                'success' => false,
                'message' => 'Course not found or inactive.',
            ], 404);
        }

        $cartToken = $request->filled('cart_token') ? $request->cart_token : (string) Str::uuid();
        $quantity = (int) ($request->quantity ?? 1);
        $unitPrice = (float) ($course->price ?? 0);

        $item = WebsiteCourseCart::where('cart_token', $cartToken)
            ->where('website_course_id', $course->id)
            ->first();

        if ($item) {
            $item->quantity = $quantity;
            $item->unit_price = $unitPrice;
            $item->save();
        } else {
            WebsiteCourseCart::create([
                'cart_token' => $cartToken,
                'website_course_id' => $course->id,
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Course added to cart successfully',
            'data' => $this->buildCartPayload($cartToken),
        ]);
    }

    /**
     * Get cart items and totals.
     * GET /api/cart?cart_token=...
     */
    public function getCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cart_token' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->getMessageBag()->first(),
            ], 400);
        }

        return response()->json([
            'success' => true,
            'message' => 'Cart fetched successfully',
            'data' => $this->buildCartPayload($request->cart_token),
        ]);
    }

    /**
     * Remove a course from the cart.
     * POST /api/cart/remove
     */
    public function removeFromCart(Request $request)
    {
        $courseId = $request->input('course_id', $request->input('website_course_id'));
        $request->merge(['course_id' => $courseId]);

        $validator = Validator::make($request->all(), [
            'cart_token' => 'required|string|max:100',
            'course_id' => 'required|integer',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->getMessageBag()->first(),
            ], 400);
        }

        WebsiteCourseCart::where('cart_token', $request->cart_token)
            ->where('website_course_id', $courseId)
            ->delete();

        return response()->json([
            'success' => true,
            'message' => 'Course removed from cart',
            'data' => $this->buildCartPayload($request->cart_token),
        ]);
    }

    /**
     * Clear all items in the cart.
     * POST /api/cart/clear
     */
    public function clearCart(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'cart_token' => 'required|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->getMessageBag()->first(),
            ], 400);
        }

        WebsiteCourseCart::where('cart_token', $request->cart_token)->delete();

        return response()->json([
            'success' => true,
            'message' => 'Cart cleared',
            'data' => $this->buildCartPayload($request->cart_token),
        ]);
    }

    /**
     * Create checkout order & Razorpay order from cart (or direct course_ids).
     * POST /api/checkout/create-order
     */
    public function createOrder(Request $request)
    {
        $participant = $request->participant;

        $validator = Validator::make($request->all(), [
            'customer_name' => 'nullable|string|max:255',
            'customer_email' => 'nullable|email|max:255',
            'customer_phone' => 'nullable|string|max:30',
            'customer_city' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
            'cart_token' => 'nullable|string|max:100',
            'course_ids' => 'nullable|array|min:1',
            'course_ids.*' => 'integer|exists:courses,id',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->getMessageBag()->first(),
            ], 400);
        }

        $customerName = $request->input('customer_name') ?: trim(($participant->first_name ?? '') . ' ' . ($participant->last_name ?? ''));
        $customerEmail = $request->input('customer_email') ?: ($participant->email ?? '');
        $customerPhone = $request->input('customer_phone') ?: ($participant->mobile ?? '');
        $customerCity = $request->input('customer_city') ?: ($participant->city ?? null);

        $lineItems = $this->resolveCheckoutItems($request);
        if (empty($lineItems)) {
            return response()->json([
                'success' => false,
                'message' => 'Your cart is empty. Add at least one course before checkout.',
            ], 400);
        }

        $totalAmount = array_sum(array_column($lineItems, 'subtotal'));
        $orderNumber = 'E3ORD-' . date('Ymd') . '-' . strtoupper(Str::random(6));

        $order = DB::transaction(function () use ($request, $participant, $customerName, $customerEmail, $customerPhone, $customerCity, $lineItems, $totalAmount, $orderNumber) {
            $order = WebsiteCourseOrder::create([
                'order_number' => $orderNumber,
                'participant_id' => $participant->id,
                'cart_token' => $request->cart_token,
                'customer_name' => $customerName ?: 'Participant #' . $participant->id,
                'customer_email' => $customerEmail,
                'customer_phone' => $customerPhone,
                'customer_city' => $customerCity,
                'notes' => $request->notes,
                'total_amount' => $totalAmount,
                'currency' => 'INR',
                'payment_status' => $totalAmount <= 0 ? 'paid' : 'pending',
                'paid_at' => $totalAmount <= 0 ? now() : null,
            ]);

            foreach ($lineItems as $item) {
                WebsiteCourseOrderItem::create([
                    'website_course_order_id' => $order->id,
                    'website_course_id' => $item['website_course_id'],
                    'course_name' => $item['course_name'],
                    'unit_price' => $item['unit_price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            return $order;
        });

        if ($totalAmount <= 0) {
            if ($request->filled('cart_token')) {
                WebsiteCourseCart::where('cart_token', $request->cart_token)->delete();
            }

            return response()->json([
                'success' => true,
                'message' => 'Order confirmed (no payment required).',
                'data' => [
                    'order' => $order->load('items'),
                    'payment_required' => false,
                ],
            ]);
        }

        $rzpOrder = $this->razorpayService->createOrder($totalAmount, $orderNumber, [
            'order_number' => $orderNumber,
            'participant_id' => $participant->id,
            'customer_email' => $customerEmail,
            'customer_phone' => $customerPhone,
            'purpose' => 'website_course_checkout',
        ]);

        $order->razorpay_order_id = $rzpOrder['order_id'];
        $order->save();

        return response()->json([
            'success' => true,
            'message' => 'Checkout order created successfully',
            'data' => [
                'order' => $order->load('items'),
                'payment_required' => true,
                'razorpay_order_id' => $rzpOrder['order_id'],
                'razorpay_key' => $rzpOrder['key_id'],
                'amount' => $rzpOrder['amount'],
                'amount_in_rupees' => $rzpOrder['amount_in_rupees'],
                'currency' => $rzpOrder['currency'],
                'is_live' => $rzpOrder['is_live'] ?? false,
            ],
        ]);
    }

    /**
     * Verify Razorpay payment and mark checkout order as paid.
     * POST /api/checkout/verify-payment
     */
    public function verifyPayment(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'razorpay_order_id' => 'required|string',
            'razorpay_payment_id' => 'required|string',
            'razorpay_signature' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => $validator->getMessageBag()->first(),
            ], 400);
        }

        $order = WebsiteCourseOrder::with('items')
            ->where('razorpay_order_id', $request->razorpay_order_id)
            ->first();

        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.',
            ], 404);
        }

        if ($order->payment_status === 'paid') {
            return response()->json([
                'success' => true,
                'message' => 'Payment already verified.',
                'data' => ['order' => $order],
            ]);
        }

        $isValid = $this->razorpayService->verifyPaymentSignature(
            $request->razorpay_order_id,
            $request->razorpay_payment_id,
            $request->razorpay_signature
        );

        if (!$isValid) {
            $order->payment_status = 'failed';
            $order->save();

            return response()->json([
                'success' => false,
                'message' => 'Invalid payment signature.',
            ], 400);
        }

        DB::transaction(function () use ($order, $request) {
            $order->payment_status = 'paid';
            $order->razorpay_payment_id = $request->razorpay_payment_id;
            $order->razorpay_signature = $request->razorpay_signature;
            $order->paid_at = now();
            $order->save();

            if ($order->cart_token) {
                WebsiteCourseCart::where('cart_token', $order->cart_token)->delete();
            }
        });

        return response()->json([
            'success' => true,
            'message' => 'Payment verified and order confirmed.',
            'data' => ['order' => $order->fresh('items')],
        ]);
    }

    /**
     * Get order status by order_number or razorpay_order_id.
     * GET /api/checkout/order-status
     */
    public function orderStatus(Request $request)
    {
        if (!$request->filled('order_number') && !$request->filled('razorpay_order_id')) {
            return response()->json([
                'success' => false,
                'message' => 'Provide order_number or razorpay_order_id.',
            ], 400);
        }

        $query = WebsiteCourseOrder::with('items');
        if ($request->filled('order_number')) {
            $query->where('order_number', $request->order_number);
        } else {
            $query->where('razorpay_order_id', $request->razorpay_order_id);
        }

        $order = $query->first();
        if (!$order) {
            return response()->json([
                'success' => false,
                'message' => 'Order not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Order fetched successfully',
            'data' => ['order' => $order],
        ]);
    }

    private function buildCartPayload(string $cartToken): array
    {
        $cartItems = WebsiteCourseCart::with('course')
            ->where('cart_token', $cartToken)
            ->get()
            ->filter(fn ($row) => $row->course !== null && (int) $row->course->is_active === 1);

        $items = $cartItems->map(function ($row) {
            $course = $row->course;
            $unitPrice = (float) ($course->price ?? $row->unit_price ?? 0);
            return [
                'cart_item_id' => $row->id,
                'website_course_id' => $course->id,
                'name' => $course->name,
                'category' => $course->category,
                'instructor' => $course->instructor,
                'duration' => $course->duration,
                'start_date' => $course->start_date,
                'image_url' => $course->image ? asset('uploads/courses/' . $course->image) : null,
                'original_price' => $course->original_price !== null ? (float) $course->original_price : null,
                'unit_price' => $unitPrice,
                'quantity' => (int) $row->quantity,
                'subtotal' => round($unitPrice * (int) $row->quantity, 2),
            ];
        })->values();

        $totalAmount = round($items->sum('subtotal'), 2);

        return [
            'cart_token' => $cartToken,
            'item_count' => $items->sum('quantity'),
            'total_amount' => $totalAmount,
            'currency' => 'INR',
            'items' => $items,
        ];
    }

    private function resolveCheckoutItems(Request $request): array
    {
        if ($request->filled('course_ids')) {
            $courses = Course::where('is_active', 1)->whereIn('id', $request->course_ids)->get();
            return $courses->map(function ($course) {
                $price = (float) ($course->price ?? 0);
                return [
                    'website_course_id' => $course->id,
                    'course_name' => $course->name,
                    'unit_price' => $price,
                    'quantity' => 1,
                    'subtotal' => $price,
                ];
            })->values()->all();
        }

        if ($request->filled('cart_token')) {
            $cartItems = WebsiteCourseCart::with('course')
                ->where('cart_token', $request->cart_token)
                ->get()
                ->filter(fn ($row) => $row->course !== null && (int) $row->course->is_active === 1);

            return $cartItems->map(function ($row) {
                $price = (float) ($row->course->price ?? $row->unit_price ?? 0);
                $qty = (int) $row->quantity;
                return [
                    'website_course_id' => $row->course->id,
                    'course_name' => $row->course->name,
                    'unit_price' => $price,
                    'quantity' => $qty,
                    'subtotal' => round($price * $qty, 2),
                ];
            })->values()->all();
        }

        return [];
    }
}
