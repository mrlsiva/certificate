<x-admin-layout title="Add Banner">
    <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
        @include('admin.banners.partials.form')
    </form>
</x-admin-layout>
