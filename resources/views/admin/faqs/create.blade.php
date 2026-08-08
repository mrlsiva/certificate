<x-admin-layout title="Add FAQ">
    <form action="{{ route('admin.faqs.store') }}" method="POST">
        @include('admin.faqs.partials.form')
    </form>
</x-admin-layout>
