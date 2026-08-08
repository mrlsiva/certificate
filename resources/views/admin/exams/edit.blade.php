<x-admin-layout title="Edit Exam">
    <form action="{{ route('admin.exams.update', $exam) }}" method="POST">
        @include('admin.exams.partials.form')
    </form>
</x-admin-layout>
