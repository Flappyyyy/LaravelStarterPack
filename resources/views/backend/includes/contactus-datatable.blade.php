@php
    // Expected: $messages (Collection)
@endphp
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- DataTables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<div class="flex flex-col gap-3">
    <div class="overflow-x-auto border rounded-xl">
        <table id="messagesTable" class="min-w-full text-sm">
            <thead class="bg-gray-50 border-b">
                <tr class="text-left text-gray-600">
                    <th class="px-4 py-3 font-semibold">#</th>
                    <th class="px-4 py-3 font-semibold">Name</th>
                    <th class="px-4 py-3 font-semibold">Email</th>
                    <th class="px-4 py-3 font-semibold">Subject</th>
                    <th class="px-4 py-3 font-semibold">Message</th>
                    <th class="px-4 py-3 font-semibold">Date</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($messages as $index => $m)
                    <tr class="border-b last:border-b-0">
                        <td class="px-4 py-3 text-gray-500">
                            {{ $index + 1 }}
                        </td>

                        <td class="px-4 py-3 font-medium text-gray-900">
                            {{ $m->name }}
                        </td>

                        <td class="px-4 py-3 text-gray-700">
                            {{ $m->email }}
                        </td>

                        <td class="px-4 py-3 text-gray-700">
                            {{ $m->subject ?? '—' }}
                        </td>

                        <td class="px-4 py-3 text-gray-700">
                            <div class="max-w-md">
                                {{ \Illuminate\Support\Str::limit($m->message, 80) }}
                            </div>
                        </td>

                        <td class="px-4 py-3 text-gray-600 whitespace-nowrap">
                            {{ optional($m->created_at)->format('M d, Y h:i A') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-gray-500">
                            No contact messages yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    $(document).ready(function() {
        $('#messagesTable').DataTable({
            pageLength: 10,
            lengthMenu: [10, 25, 50, 100],
            order: [
                [5, 'desc']
            ], // sort by Date column
        });
    });
</script>
