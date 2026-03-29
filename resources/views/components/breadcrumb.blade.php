<nav class="bg-gray-50 border-b border-gray-200" aria-label="Breadcrumb">
    <div class="container mx-auto px-4 py-2">
        <ol class="flex flex-wrap items-center gap-1 text-sm text-gray-500" itemscope itemtype="https://schema.org/BreadcrumbList">
            @foreach($breadcrumbs as $index => $crumb)
                <li itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
                    @if($index < count($breadcrumbs) - 1)
                        <a href="{{ $crumb['url'] }}" itemprop="item" class="hover:text-blue-700 transition-colors">
                            <span itemprop="name">{{ $crumb['name'] }}</span>
                        </a>
                        <meta itemprop="position" content="{{ $index + 1 }}">
                        <span class="mx-1 text-gray-400">/</span>
                    @else
                        <span itemprop="name" class="text-gray-700 font-medium">{{ $crumb['name'] }}</span>
                        <meta itemprop="item" content="{{ url()->current() }}">
                        <meta itemprop="position" content="{{ $index + 1 }}">
                    @endif
                </li>
            @endforeach
        </ol>
    </div>
</nav>
