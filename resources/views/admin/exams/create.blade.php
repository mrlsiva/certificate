<x-admin-layout title="Add Exam">
    <form action="{{ route('admin.exams.store') }}" method="POST">
        @include('admin.exams.partials.form')
    </form>
</x-admin-layout>
