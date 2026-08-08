<x-admin-layout title="Edit FAQ">
    <form action="{{ route('admin.faqs.update', $faq) }}" method="POST">
        @include('admin.faqs.partials.form')
    </form>
</x-admin-layout>
