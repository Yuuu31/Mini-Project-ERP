
@props([
    'href' => url()->previous(),
    'label' => 'Kembali',
])

<a href="{{ $href }}"
   class="inline-flex items-center gap-2 rounded-lg
          border border-gray-200 bg-white px-4 py-2.5
          text-sm font-medium text-gray-600
          transition hover:border-brand-500
          hover:bg-brand-50 hover:text-brand-600
          focus:outline-none focus:ring-2
          focus:ring-brand-100">

    <svg xmlns="http://www.w3.org/2000/svg"
         width="18" height="18"
         viewBox="0 0 24 24"
         fill="none"
         stroke="currentColor"
         stroke-width="2"
         stroke-linecap="round"
         stroke-linejoin="round">
        <path d="m15 18-6-6 6-6"/>
        <path d="M20 12H9"/>
    </svg>

    {{ $label }}

</a>
