<x-admin-layout title="Add IT Training">
    <form action="{{ route('admin.trainings.store') }}" method="POST" enctype="multipart/form-data">
        @include('admin.trainings.partials.form')
    </form>
</x-admin-layout>
