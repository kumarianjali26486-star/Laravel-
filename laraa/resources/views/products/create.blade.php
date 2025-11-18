<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Contact</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 p-6">
  <div class="max-w-xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl mb-4">Contact Us</h1>

    @if(session('success'))
      <div class="bg-green-100 text-green-800 p-3 rounded mb-4">
        {{ session('success') }}
      </div>
    @endif

    @if($errors->any())
      <div class="bg-red-50 text-red-800 p-3 rounded mb-4">
        <ul>
          @foreach($errors->all() as $err)
            <li>{{ $err }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form action="{{ route('contact.store') }}" method="post" class="space-y-4">
      @csrf
      <div>
        <label class="block text-sm">Name</label>
        <input name="name" value="{{ old('name') }}" class="w-full border rounded p-2" required>
      </div>
      <div>
        <label class="block text-sm">Email</label>
        <input name="email" type="email" value="{{ old('email') }}" class="w-full border rounded p-2" required>
      </div>
      <div>
        <label class="block text-sm">Subject</label>
        <input name="subject" value="{{ old('subject') }}" class="w-full border rounded p-2">
      </div>
      <div>
        <label class="block text-sm">Message</label>
        <textarea name="message" rows="6" class="w-full border rounded p-2" required>{{ old('message') }}</textarea>
      </div>
      <div>
        <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded">Send Message</button>
      </div>
    </form>
  </div>
</body>
</html>