<x-HomeLayout :title="$title ?? ''" :banners="$banners ?? ''">
    @include('components.organisms.Search')
    </div>
    @include('components.organisms.Destination')
    @include('components.organisms.Package')
    @include('components.organisms.Gallery')
    @include('components.organisms.Articles')
    @include('components.organisms.Testimonial')
</x-HomeLayout>
