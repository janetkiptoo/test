@extends('layouts.web')

@section('title', 'home ')

@section('content')


 <section class="flex flex-col md:flex-row justify-between  px-6 md:px-10 py-10 gap-6  min-h-screen">
    <div class=" space-y-10">
        <h1 class="text-gray-800  font-bold mb-8 text-2xl">Student loans made simple</h1>
        <p> Welcome to student loan, a student-focused loan platform created to support learners in achieving their academic goals. We provide accessible, affordable, and transparent loan solutions to help students cover tuition, learning materials, and essential academic expenses. </p>

          <button class="bg-blue-500 hover:bg-blue-700 text-white px-8 py-2 rounded center "> <a href="create">Register as a student</a></button>
    </div>
    <div >
        <!-- <img src="https://images.pexels.com/photos/35545648/pexels-photo-35545648.jpeg" class=" w-90  object-cover" alt="students studying"> -->
    </div>
</section>

@endsection