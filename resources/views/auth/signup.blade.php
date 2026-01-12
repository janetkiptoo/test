@extends('layouts.auth')

@section('title', 'Sign Up')

@section('content')
<section class="flex justify-center items-center py-12 px-6 flex flex-col min-h-screen space-y-4 bg-gray-300">
    <div class="bg-white rounded-lg shadow-lg p-8 max-w-md w-full">

        <h1 class="text-2xl font-bold text-gray-800 text-center mb-6">Create Your Account</h1>
        <p class="text-gray-600 text-center mb-6">Sign up to start applying for student loans.</p>

        <form action="/signup" method="POST" class="space-y-4">
        @csrf
            <div>
                <label for="name" class="block text-gray-700 mb-1">First Name</label>
                <input type="text" id="name" name="name" class="w-full border border-gray-300 rounded px-3 py-2 ">
        
                <label for="email" class="block text-gray-700  mb-1">Email</label>
                <input type="email" id="email" name="email"  class="w-full border border-gray-300 rounded px-3 py-2 ">
        
                <label for="password" class="block text-gray-700 mb-1">Password</label>
                <input type="password" id="password" name="password"  class="w-full border border-gray-300 rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            
                <label for="confirm_password" class="block text-gray-700 mb-1">Confirm Password</label>
                <input type="password" id="confirm_password" name="confirm_password" class="w-full border border-gray-300 rounded px-3 py-2 ">
            </div>

            <button type="submit" class=" bg-blue-500 hover:bg-blue-700 text-white px-40 py-2 rounded mt-4">Sign Up
            </button>
        </form>

        <p class="text-center text-gray-600 mt-4">
            Already have an account? <a href="/login" class="text-blue-500 hover:text-blue-700 ">Login here</a>
        </p>

    </div>
</section>
@endsection
