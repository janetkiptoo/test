 <div class=" flex items-center justify-between px-4 py-2 bg-sky-500">
        <div class="flex items-center gap-2">
         <img src="https://images.pexels.com/photos/2230796/pexels-photo-2230796.jpeg" class="h-14 w-14 rounded-full object-cover" alt="logo">
        </div>

        <div >
            <ul class=" text-black flex font-bold items-center gap-9">
                <li><a href="{{ route('web.home') }}" class=" hover:text-blue-200">HOME</a></li>
                <li><a href="{{ route('web.about') }}" class=" hover:text-blue-200">ABOUT</a></li>
                <li><a href="{{ route('web.services') }}" class=" hover:text-blue-200">SERVICES</a></li>
                <li><a href="{{ route('web.contact') }}" class=" hover:text-blue-200">CONTACT</a></li>
                </ul>
                </div>

              <div class="flex gap-6  ">
                <a href="{{ route('auth.login') }}">
                 <button class="bg-blue-500 hover:bg-blue-700 text-white  px-4 rounded">login</button>
                </a>
                <a href="{{ route('auth.signup') }}">
                <button class="bg-blue-500 hover:bg-blue-700 text-white px-4 rounded">sign up</button>
                </a>
                </div>

 </div>