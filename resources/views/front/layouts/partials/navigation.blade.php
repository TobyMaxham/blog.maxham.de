<div id="navigation" class="flex text-sm pt-4 py-2 mb-8">
    <div class="hidden lg:inline lg:w-1/4">
        <a class="text-black" href="/">{{ config('blog.name_small') }} <br /> <div class="text-gray">{{ config('blog.seo.title') }}</div></a>
    </div>
    <div class="flex-1 lg:w-3/4 items-end">
        <nav>
            {{ Menu::main() }}
        </nav>
    </div>
</div>
