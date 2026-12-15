@props(['todo'])

<li class="flex items-center justify-between rounded border bg-white p-3">
    <div>
        <p @class(['font-medium', 'line-through text-gray-400' => $todo['done']])>
            {{ $todo['title'] }}
        </p>
        <p class="text-sm text-gray-500">Due {{ $todo['due_date'] }}</p>
    </div>

    <span @class([
        'rounded px-2 py-1 text-xs',
        'bg-red-100 text-red-700' => $todo['priority'] === 'high',
        'bg-yellow-100 text-yellow-700' => $todo['priority'] === 'medium',
        'bg-green-100 text-green-700' => $todo['priority'] === 'low',
    ])>
        {{ $todo['priority'] }}
    </span>
</li>