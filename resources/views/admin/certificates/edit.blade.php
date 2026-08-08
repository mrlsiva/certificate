<x-admin-layout title="Edit Certificate">
    <form action="{{ route('admin.certificates.update', $certificate) }}" method="POST" enctype="multipart/form-data">
        @include('admin.certificates.partials.form')
    </form>
</x-admin-layout>
