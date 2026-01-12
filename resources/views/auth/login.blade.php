@extends('layouts.auth')

@section('title', 'login ')

@section('content')
    <section class="flex justify-center items-center py-1 px-6 bg-gray-300 flex flex-col min-h-screen space-y-6">
    <div class="rounded-lg shadow-lg  p-4 max-w-md bg-white">
    <h2 class="text-2xl font-bold text-center mb-4">Login</h2>
    <p class="text-gray-600 text-center">Login to continue</p>
    
    <form action="/login" class="space-y-4 mt-4" method="POST">
        
    <div> 
        <label for="email" class="block text-gray-700 font-semibold mb-1">Email</label>
        <input type="email" name="email" id="email" class="border border-gray-300 rounded px-3 py-2 w-full">
    </div>

    <div>
        <label for="password" class="block text-gray-700 font-semibold mb-1">Password</label>
        <input type="password" name="password" id="password" class="border border-gray-300 rounded px-3 py-2 w-full">
    </div>

    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white px-40 py-2 rounded mt-4">login</button>
    </form>
    <p class="text-center text-gray-600 mt-4"> do not have an account? <a href="/sign up" class="text-blue-500 hover:text-blue-700 ">sign up here</a>
        </p>
    </div>

    </section>
    
@endsection