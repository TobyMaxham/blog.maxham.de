@include('front.layouts.partials.head')

<div class="max-w-5xl mx-auto min-h-screen flex items-center pb-16">
    <div class="md:flex items-end">
        <div class="mb-4 md:mb-0 pr-4 mr-4">
            <img src="{{ url('images/404.png') }}" width="673" alt="Oops… this page doesn’t exist or has wandered off.">
        </div>
        <div class="font-sans text-black leading-none text-center md:text-left">
            <h1 class="text-5xl font-extrabold mb-2">{{ $errorCode }}</h1>
            <p class="text-xl text-gray-700">
                Oops… this page doesn’t exist or has wandered off.
                @if($homeLink ?? false)
                    <br>
                    <a href="{{ url('/') }}" class="link">Back to homepage</a>
                @endif
            </p>
        </div>
    </div>
</div>
