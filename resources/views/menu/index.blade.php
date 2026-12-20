<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-bold text-2xl text-gray-800 leading-tight">
                Menu Management
            </h2>
            <div class="flex items-center gap-3">
                <a href="{{ route('billing.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-sm text-gray-700 hover:bg-gray-50 transition shadow-sm">
                    POS Billing
                </a>
                <a href="{{ route('invoices.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-lg font-semibold text-sm text-gray-700 hover:bg-gray-50 transition shadow-sm">
                    Bill History
                </a>
                <a href="{{ route('menu.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-lg font-semibold text-sm text-white hover:bg-blue-700 transition shadow-sm">
                    + Add Item
                </a>
            </div>
        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6" style="font-family: 'Inter', Arial, sans-serif;">
        @if (session('success'))
            <div class="p-4 bg-green-100 border border-green-300 text-green-800 rounded-xl text-sm">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow-sm rounded-xl p-8">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b-2 border-gray-200 bg-gray-50 text-xs uppercase text-gray-600">
                            <th class="py-4 px-4 font-semibold">Name</th>
                            <th class="py-4 px-4 font-semibold">Category</th>
                            <th class="py-4 px-4 font-semibold">Price (&#8377;)</th>
                            <th class="py-4 px-4 font-semibold">Status</th>
                            <th class="py-4 px-4 font-semibold text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 text-sm">
                        @forelse ($items as $item)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="py-4 px-4 font-medium text-gray-800">{{ $item->name }}</td>
                                <td class="py-4 px-4 text-gray-600">{{ $item->category }}</td>
                                <td class="py-4 px-4 font-semibold text-gray-800">&#8377;{{ number_format($item->price, 2) }}</td>
                                <td class="py-4 px-4">
                                    @if ($item->is_available)
                                        <span class="px-3 py-1 text-xs font-semibold bg-green-100 text-green-700 rounded-full">Available</span>
                                    @else
                                        <span class="px-3 py-1 text-xs font-semibold bg-gray-200 text-gray-600 rounded-full">Inactive</span>
                                    @endif
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <div class="flex justify-end items-center gap-2">
                                        <a href="{{ route('menu.edit', $item) }}"
                                           class="inline-flex items-center px-3 py-1.5 bg-gray-100 hover:bg-blue-600 hover:text-white text-gray-700 text-xs font-medium rounded-lg transition">
                                            Edit
                                        </a>

                                        @if ($item->is_available)
                                            <form action="{{ route('menu.destroy', $item) }}" method="POST" class="inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center px-3 py-1.5 bg-red-50 hover:bg-red-600 hover:text-white text-red-600 text-xs font-medium rounded-lg transition"
                                                        onclick="return confirm('Deactivate this item?')">
                                                    Deactivate
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-gray-500">
                                    <div class="text-base mb-2">No menu items yet.</div>
                                    <a href="{{ route('menu.create') }}" class="text-blue-600 hover:underline font-medium">
                                        Add your first item →
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-6">
                {{ $items->links() }}
            </div>
        </div>
    </div>
</x-app-layout>