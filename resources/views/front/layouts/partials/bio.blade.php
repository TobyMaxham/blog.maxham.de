<div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100">
    <div class="flex items-center gap-3.5 mb-3">
        <img src="{{ url('images/avatar.jpg') }}" alt="{{ config('blog.author') }}" class="w-20 h-20 rounded-full object-cover ring-2 ring-blue-50 flex-shrink-0">
        <div>
            <p class="text-sm font-semibold text-gray-900">{{ config('blog.author') }}</p>
            <p class="text-xs text-gray-400">{{ config('blog.author_tagline') }}</p>
        </div>
    </div>
    <p class="text-[13px] leading-relaxed text-gray-500">
        I'm a Laravel developer building and maintaining web applications in production at
        <a href="https://tricept.de" target="_blank" class="text-blue-500 hover:text-blue-700 transition-colors duration-200 underline decoration-blue-200 hover:decoration-blue-400 underline-offset-2">
            Tricept
        </a>.
        I also work on my own projects like
        <a href="https://zhylon.net" class="text-blue-500 hover:text-blue-700 transition-colors duration-200 underline decoration-blue-200 hover:decoration-blue-400 underline-offset-2">
            Zhylon
        </a>
        or
        <a href="https://sitealarm.de" class="text-blue-500 hover:text-blue-700 transition-colors duration-200 underline decoration-blue-200 hover:decoration-blue-400 underline-offset-2">
            Sitealarm
        </a>
        and share insights from real-world development.
    </p>
    <a href="{{ config('blog.socials.x_link') }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1.5 mt-3.5 text-xs font-medium text-gray-400 hover:text-gray-700 transition-colors duration-200">
        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
        Follow on X
    </a>
</div>
