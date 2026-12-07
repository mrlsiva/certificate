<x-admin-layout title="Edit IT Training">
    <form action="{{ route('admin.trainings.update', $training) }}" method="POST" enctype="multipart/form-data">
        @include('admin.trainings.partials.form')
    </form>
</x-admin-layout>
