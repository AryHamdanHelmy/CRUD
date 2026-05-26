<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="px-8 py-8">

@auth 
<p>Selamat anda berhasil Login</p>
<form class="bg-white p-8 rounded-1g shadow-md w-full max-w-md" action="/logout" method="post">
    @csrf
<button type="submit" class="bg-blue-400 hover:bg-blue-500 border p-1 rounded-md w-full text-white">logout</button>
</form>
@else
<div class="w-full">
    <div class="flex justify-center md:justify-end">
        <div class="hidden md:block h-120 w-120 absolute left-60">
            <div class="flex justify-center my-10">
                <H1 class="font-bold text-3xl text-center text-white">Selamat datang di YaniStore</H1>
            </div>
        </div>
        <div class="md:mr-20 w-50">
            <h2 class="font-bold text-white text-center text-xl my-2"> Register</h2>
            <form class="p-2 w-full" action="/register" method="post">
            @csrf
            <input name ="name" type="text" placeholder="name" class="w-full p-2 mb-2 bg-white rounded-2xl focus:outline-none focus:ring-2 focus:ring-gray-400">
            <input name ="email" type="text" placeholder="email" class="w-full p-2 mb-2 bg-white rounded-2xl focus:outline-none focus:ring-2 focus:ring-gray-400">
            <input name ="password" type="password" placeholder="password" class="w-full p-2 mb-2 bg-white rounded-2xl focus:outline-none focus:ring-2 focus:ring-gray-400">
            <button type="submit" class="bg-gray-500 hover:bg-gray-700 p-2 rounded-2xl w-full text-white">Register</button>
            </form>
        </div>
    </div>
</div>
<div class="w-full">
    <div class="flex justify-center md:justify-end">
        <div class="md:mr-20 w-50">
            <h2 class="font-bold text-white text-xl text-center my-2"> Login</h2>
        <form class="p-2 w-full" action="/login" method="post">
        @csrf
        <input name="loginname" type="text" placeholder="name" class="w-full p-2 mb-2 bg-white rounded-2xl focus:outline-none focus:ring-2 focus:ring-gray-400">
        <input name="loginpassword" type="password" placeholder="password" class="w-full p-2 mb-2 bg-white rounded-2xl focus:outline-none focus:ring-2 focus:ring-gray-400">
        <button type="submit" class="bg-gray-500 hover:bg-gray-700 p-2 rounded-2xl w-full text-white">Log in</button>
    </form>
    </div>
</div>
</div>
    @endauth   
</body>
</html>