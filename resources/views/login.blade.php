<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    @vite('resources/css/app.css')
</head>
<body>
    <div class="container m-auto">
        <form action="{{route('login')}}" method="POST" class="gap-4 flex flex-col justify-center">
            @if ($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                    <strong class="font-bold">Whoops!</strong>
                    <span class="block sm:inline">There were some problems with your input.</span>
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @csrf
            <input type="text" autocomplete autofocus name="email" value="{{old('email')}}" class="border p-2 w-full" placeholder="Type your email">
            <input type="password" name="password" value="{{old('password')}}" class="border p-2 w-full" placeholder="Type your password">
            <input type="submit" value="Login" class="border rounded hover:bg-blue-400 transition cursor-pointer p-2 w-full bg-blue-500 text-white">
            {{-- <button class="border rounded hover:bg-blue-400 transition cursor-pointer p-2 w-full bg-blue-500 ">Sign in</button> --}}
        </form>

    </div>
</body>
</html>