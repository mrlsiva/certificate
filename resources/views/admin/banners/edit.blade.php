<x-admin-layout title="Edit Banner">
    <form action="{{ route('admin.banners.update', $banner) }}" method="POST" enctype="multipart/form-data">
        @include('admin.banners.partials.form')
    </form>
</x-admin-layout>
