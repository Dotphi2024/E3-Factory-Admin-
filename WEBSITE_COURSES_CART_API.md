# E3 Factory — Website Courses, Cart & Checkout API Guide (for Next.js Frontend)

## Base URLs

- **Local (XAMPP):** `http://localhost/E3-Factory-Admin-/public/api`
- **Local (`php artisan serve`):** `http://127.0.0.1:8000/api`
- **Live:** `https://app.e3factory.in/api`

Recommended `.env.local` in Next.js:
```env
NEXT_PUBLIC_API_BASE_URL=http://localhost/E3-Factory-Admin-/public/api
```

> **Auth Flow:** Course listing (`/api/getWebsiteCourses`, `/api/getWebsiteCourseDetails`) and Cart (`/api/cart*`) are public. **Checkout (`/api/checkout/*`) requires a registered/logged-in Participant** (`Authorization: Bearer <token>`). If the user is not logged in, prompt them to Register (`POST /api/register`) or Login (`POST /api/login` → `POST /api/verify-otp`) first.

---

## 1. Courses Listing & Details

### 1.1 List Active Programs / Courses
- **Method & Path:** `GET /api/getPrograms` (returns `data.programs`) or `GET /api/getWebsiteCourses` (returns `data.courses`)
- **Response (`200`):**
```json
{
  "success": true,
  "message": "Courses fetched successfully",
  "data": {
    "courses": [
      {
        "id": 1,
        "name": "E3 in Actions Series",
        "category": "Complete Family Education",
        "instructor": "Avinash Sisode",
        "duration": "9 Months",
        "start_date": "1st September",
        "original_price": "25000.00",
        "price": "10000.00",
        "image": "1797839446_image_banner.jpg",
        "calendar_image": "1797839446_calendar_image_cal.jpg",
        "description": "About course text...",
        "enrollment_details": "For Today: ₹10,000\nAfterwards: ₹15,000",
        "highlights": "22 classrooms (online sessions)\n3 Weekends (full day offline session)",
        "requirements": "Commitment to attend all sessions",
        "tags": "E3, E3 in Actions Series",
        "audience": "Individuals seeking to enhance leadership skills",
        "is_active": 1,
        "image_url": "http://localhost/E3-Factory-Admin-/public/uploads/courses/...",
        "calendar_image_url": "http://localhost/E3-Factory-Admin-/public/uploads/courses/...",
        "highlights_list": ["22 classrooms (online sessions)", "3 Weekends (full day offline session)"],
        "requirements_list": ["Commitment to attend all sessions"],
        "audience_list": ["Individuals seeking to enhance leadership skills"],
        "tags_list": ["E3", "E3 in Actions Series"]
      }
    ]
  }
}
```

### 1.2 Get Single Course Details
- **Method & Path:** `GET /api/getWebsiteCourseDetails?id={id}`
- **Query Params:** `id` (required, integer)
- **Response (`200`):**
```json
{
  "success": true,
  "message": "Course details fetched successfully",
  "data": {
    "course": { "...same shape as above..." }
  }
}
```

---

## 2. Cart APIs

> Store `cart_token` in `localStorage` on the frontend. On the first `/api/cart/add` call, you can omit `cart_token` and the backend will generate and return one; pass that `cart_token` on all subsequent cart/checkout requests.

### 2.1 Add Course to Cart
- **Method & Path:** `POST /api/cart/add`
- **Body (JSON):**
```json
{
  "course_id": 1,
  "cart_token": "optional-uuid-from-localStorage",
  "quantity": 1
}
```
- **Response (`200`):**
```json
{
  "success": true,
  "message": "Course added to cart successfully",
  "data": {
    "cart_token": "d6a1f3e0-...",
    "item_count": 1,
    "total_amount": 10000,
    "currency": "INR",
    "items": [
      {
        "cart_item_id": 1,
        "website_course_id": 1,
        "name": "E3 in Actions Series",
        "category": "Complete Family Education",
        "instructor": "Avinash Sisode",
        "duration": "9 Months",
        "start_date": "1st September",
        "image_url": "http://localhost/E3-Factory-Admin-/public/uploads/courses/...",
        "original_price": 25000,
        "unit_price": 10000,
        "quantity": 1,
        "subtotal": 10000
      }
    ]
  }
}
```

### 2.2 Get Cart
- **Method & Path:** `GET /api/cart?cart_token={cart_token}`
- **Response (`200`):** Same `data` object as `/api/cart/add`.

### 2.3 Remove Course from Cart
- **Method & Path:** `POST /api/cart/remove`
- **Body (JSON):**
```json
{
  "cart_token": "d6a1f3e0-...",
  "course_id": 1
}
```
- **Response (`200`):** Same `data` object with updated `items` and `total_amount`.

### 2.4 Clear Cart
- **Method & Path:** `POST /api/cart/clear`
- **Body (JSON):**
```json
{
  "cart_token": "d6a1f3e0-..."
}
```

---

## 3. Auth Before Checkout (Register / Login)

Before calling `/api/checkout/*`, the user must have a valid `token`:
- **Existing user:** `POST /api/login` (`{ mobile }`) → `POST /api/verify-otp` (`{ mobile, otp }`) → returns `data.participant.token` (or `data.token`).
- **New user:** `POST /api/register` (`{ first_name, last_name, mobile, batch_id, email?, city? }`) → returns `data.participant.token`.
- Pass `Authorization: Bearer <token>` in the header for all `/api/checkout/*` calls (unauthenticated calls return `401`).

---

## 4. Checkout & Payment APIs (Razorpay — Auth Required)

### 4.1 Create Checkout Order
- **Method & Path:** `POST /api/checkout/create-order`
- **Headers:** `Authorization: Bearer <token>`
- **Body (JSON):** Pass `cart_token` (or `course_ids: [1, 2]` for direct buy-now checkout). Customer fields are optional because they auto-fill from the logged-in participant:
```json
{
  "cart_token": "d6a1f3e0-...",
  "customer_name": "Optional override",
  "customer_email": "Optional override",
  "customer_phone": "Optional override",
  "customer_city": "Optional override",
  "notes": "Optional note"
}
```
- **Response (`200`):**
```json
{
  "success": true,
  "message": "Checkout order created successfully",
  "data": {
    "order": {
      "id": 1,
      "order_number": "E3ORD-20261221-XXXXXX",
      "total_amount": "10000.00",
      "currency": "INR",
      "payment_status": "pending",
      "razorpay_order_id": "order_...",
      "items": []
    },
    "payment_required": true,
    "razorpay_order_id": "order_...",
    "razorpay_key": "rzp_...",
    "amount": 1000000,
    "amount_in_rupees": 10000,
    "currency": "INR",
    "is_live": true
  }
}
```
> Pass `razorpay_key`, `amount` (paise), `currency`, and `razorpay_order_id` to the Razorpay Web Checkout modal (`https://checkout.razorpay.com/v1/checkout.js` → `new window.Razorpay(options).open()`). No Razorpay secret or key is needed in frontend `.env`.

### 4.2 Verify Razorpay Payment
Call this inside Razorpay's `handler(response)` callback after payment succeeds:
- **Method & Path:** `POST /api/checkout/verify-payment`
- **Headers:** `Authorization: Bearer <token>`
- **Body (JSON):**
```json
{
  "razorpay_order_id": "order_...",
  "razorpay_payment_id": "pay_...",
  "razorpay_signature": "..."
}
```
- **Response (`200`):**
```json
{
  "success": true,
  "message": "Payment verified and order confirmed.",
  "data": {
    "order": {
      "order_number": "E3ORD-20261221-XXXXXX",
      "payment_status": "paid",
      "paid_at": "2026-12-21T08:40:00.000000Z",
      "items": []
    }
  }
}
```
> On success, the backend automatically clears the cart for that `cart_token`.

### 4.3 Check Order Status
- **Method & Path:** `GET /api/checkout/order-status?order_number={order_number}` (or `?razorpay_order_id={razorpay_order_id}`)
- **Headers:** `Authorization: Bearer <token>`
- **Response (`200`):** Returns `{ success: true, data: { order: { ... } } }`.

---

## 4. Batches API (Reference)
- **`GET /api/getBatches`** — Returns active batches (`data.batches`).
