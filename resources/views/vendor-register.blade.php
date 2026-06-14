
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Registration</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 flex items-center justify-center min-h-screen py-12 px-4">

    <div class="bg-white p-8 rounded-2xl shadow-xl border border-slate-100 w-full max-w-md">

        <div class="mb-6 text-center">
            <h2 class="text-4xl font-extrabold text-emerald-600">
                Register as a Vendor
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Showcase your services and connect with customers.
            </p>
        </div>

        <form action="{{ route('vendor.register.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Business Name
                </label>
                <input
                    type="text"
                    name="business_name"
                    required
                    placeholder="e.g. Magic Moments Photography"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                >
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Category
                </label>
                <input
                    type="text"
                    name="category"
                    required
                    placeholder="Photographer, Salon, Catering..."
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                >
            </div>

            <div class="mb-4">
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    Phone Number
                </label>
                <input
                    type="text"
                    name="phone"
                    required
                    placeholder="e.g. 077XXXXXXXX"
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                >
            </div>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-slate-700 mb-1">
                    About (Optional)
                </label>
                <textarea
                    name="about"
                    rows="4"
                    placeholder="Tell us about your services..."
                    class="w-full rounded-xl border border-slate-300 px-4 py-3 focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                ></textarea>
            </div>

            <button
                type="submit"
                class="w-full bg-emerald-600 hover:bg-emerald-700 text-white font-bold py-3 rounded-xl transition duration-200"
            >
                Register
            </button>
        </form>

        <p class="mt-4 text-center text-sm text-slate-500">
            Looking for wedding services?
            <a href="{{ route('customer.register') }}"
               class="font-semibold text-emerald-600 hover:text-emerald-700">
                Register as a Customer
            </a>
        </p>

    </div>

</body>
</html>

