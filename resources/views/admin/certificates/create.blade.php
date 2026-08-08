<x-admin-layout title="Add Certificate">
    <form action="{{ route('admin.certificates.store') }}" method="POST" enctype="multipart/form-data">
        @include('admin.certificates.partials.form')
    </form>
</x-admin-layout>
