<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col justify-center items-center gap-4">

@auth 
<p>Selamat anda berhasil Login</p>
<form class="bg-white p-8 rounded-1g shadow-md w-full max-w-md" action="/logout" method="post">
    @csrf
<button type="submit" class="bg-blue-400 hover:bg-blue-500 border p-1 rounded-md w-full text-white">logout</button>
</form>
@else
<div>
    <h2 class="font-bold text-white  max-w-md text-center text-lg/8 text-[22px]"> Register</h2>
    <form class="bg-white p-5 rounded-lg shadow-md w-full max-w-md" action="/register" method="post">
        @csrf
        <input name ="name" type="text" placeholder="name" class=" w-full p-1 mb-2 border border-gray-400 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-400">
        <input name ="email" type="text" placeholder="email" class=" w-full p-1 mb-2 border border-gray-400 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-400">
        <input name ="password" type="password" placeholder="password" class=" w-full p-1 mb-2 border border-gray-400 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-400">
        <button type="submit" class="bg-gray-500 hover:bg-gray-700 border p-1 rounded-md w-full text-white">Register</button>
</form>
</div>
<div>
    <h2 class="font-bold text-white text-lg/8 text-center text-[22px]"> Login</h2>
    <form class="bg-white p-5 rounded-lg shadow-md w-full max-w-md" action="/login" method="post">
        @csrf
        <input name="loginname" type="text" placeholder="name" class="w-full p-1 mb-2 border border-gray-400 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-400">
        <input name="loginpassword" type="password" placeholder="password" class="w-full p-1 mb-2 border border-gray-400 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-400">
        <button type="submit" class="bg-gray-500 hover:bg-gray-700 border p-1 rounded-md w-full text-white">Log in</button>
</form>
</div>
    @endauth   
</body>
</html>