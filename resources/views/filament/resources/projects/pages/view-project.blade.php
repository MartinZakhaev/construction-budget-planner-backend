<x-filament-panels::page>
    @php
        /** @var \App\Models\Project $project */
        $project = $this->getRecord();
        $metrics = $this->projectMetrics;
        $divisions = $this->projectDivisions;
        $owner = $project->owner;
        $markupDisplay = $project->markup_percent !== null
            ? rtrim(rtrim(number_format((float) $project->markup_percent, 2), '0'), '.') . '%'
            : '—';
    @endphp

    <div class="space-y-10">
        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900/60">
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Task Cost</dt>
                <dd class="mt-2 text-2xl font-semibold text-gray-900 dark:text-white">
                    {{ $this->formatCurrency($metrics['total_cost']) }}
                </dd>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Based on all project tasks.</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900/60">
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Markup Rate</dt>
                <dd class="mt-2 text-2xl font-semibold text-gray-900 dark:text-white">{{ $markupDisplay }}</dd>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Stored on the project record.</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900/60">
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Divisions</dt>
                <dd class="mt-2 text-2xl font-semibold text-gray-900 dark:text-white">{{ $metrics['divisions'] }}</dd>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Segmented scopes of work.</p>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-800 dark:bg-gray-900/60">
                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Tasks & Resources</dt>
                <dd class="mt-2 text-2xl font-semibold text-gray-900 dark:text-white">{{ $metrics['tasks'] }}</dd>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    {{ $metrics['materials'] }} materials • {{ $metrics['tools'] }} tools
                </p>
            </div>
        </section>

        <section class="grid gap-6 lg:grid-cols-3">
            <div class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900/60 lg:col-span-2">
                <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-800">
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Project Overview</h2>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">High-level information about this project.</p>
                </div>
                <div class="px-6 py-6">
                    <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2">
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Project Name</dt>
                            <dd class="mt-1 text-sm font-medium text-gray-900 dark:text-white">
                                {{ $project->name ?? 'Untitled project' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Project Code</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                                {{ $project->code ?? '—' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Location</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                                {{ $project->location ?? 'Location not specified' }}
                            </dd>
                        </div>
                        <div>
                            <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Divisions</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                                {{ $metrics['divisions'] }} ({{ $metrics['tasks'] }} tasks)
                            </dd>
                        </div>
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Summary</dt>
                            <dd class="mt-2 text-sm leading-relaxed text-gray-700 dark:text-gray-300">
                                {{ $project->description ?? 'No project summary provided yet.' }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="space-y-6">
                <div class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900/60">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-800">
                        <h2 class="text-base font-semibold text-gray-900 dark:text-white">People & Timeline</h2>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Ownership and lifecycle history.</p>
                    </div>
                    <div class="px-6 py-6">
                        <dl class="space-y-4 text-sm">
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Owner</dt>
                                <dd class="mt-1 text-gray-900 dark:text-white">
                                    {{ $owner?->name ?? 'No owner assigned' }}
                                </dd>
                                <dd class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                                    @if ($owner?->email)
                                        <a href="mailto:{{ $owner->email }}" class="hover:text-primary-600">
                                            {{ $owner->email }}
                                        </a>
                                    @else
                                        Email not provided
                                    @endif
                                </dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Created</dt>
                                <dd class="mt-1 text-gray-900 dark:text-white">{{ $this->formatDate($project->created_at) }}</dd>
                            </div>
                            <div>
                                <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Last Updated</dt>
                                <dd class="mt-1 text-gray-900 dark:text-white">{{ $this->formatDate($project->updated_at) }}</dd>
                            </div>
                            @if ($project->trashed())
                                <div>
                                    <dt class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">Deleted At</dt>
                                    <dd class="mt-1 text-rose-600 dark:text-rose-400">{{ $this->formatDate($project->deleted_at) }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                </div>
            </div>
        </section>

        <section class="rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900/60">
            <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-800">
                <h2 class="text-base font-semibold text-gray-900 dark:text-white">Work Breakdown</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                    Expand a division to explore its tasks and per-task materials or tools.
                </p>
            </div>

            @if ($divisions->isEmpty())
                <p class="px-6 py-10 text-sm text-gray-500 dark:text-gray-400">
                    No work divisions have been recorded for this project yet.
                </p>
            @else
                <div class="overflow-hidden">
                    <table class="w-full text-sm">
                        <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:bg-gray-900/40 dark:text-gray-400">
                            <tr>
                                <th class="px-6 py-3">Division</th>
                                <th class="px-6 py-3">Work Division</th>
                                <th class="px-6 py-3 text-center">Tasks</th>
                                <th class="px-6 py-3 text-right">Task Total</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-800">
                            @foreach ($divisions as $division)
                                @php
                                    $taskCount = $division->tasks->count();
                                    $taskTotal = (float) $division->tasks->sum('total_price');
                                @endphp
                                <tr
                                    x-data="{ open: false }"
                                    wire:key="division-{{ $division->id ?? $loop->index }}"
                                    class="bg-white dark:bg-gray-900/40"
                                >
                                    <td class="px-6 py-4 align-top">
                                        <div class="flex items-start gap-3">
                                            <button
                                                type="button"
                                                x-on:click="open = !open"
                                                class="mt-1 flex h-8 w-8 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-500 transition hover:border-primary-400 hover:text-primary-600 focus:outline-none focus:ring-2 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900"
                                                aria-label="Toggle tasks for {{ $division->name ?? 'division' }}"
                                            >
                                                <svg
                                                    class="h-4 w-4 transition-transform duration-200"
                                                    x-bind:class="{ 'rotate-180': open }"
                                                    xmlns="http://www.w3.org/2000/svg"
                                                    fill="none"
                                                    viewBox="0 0 24 24"
                                                    stroke-width="1.5"
                                                    stroke="currentColor"
                                                >
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                                </svg>
                                            </button>
                                            <div>
                                                <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                                    {{ $division->name ?? 'Untitled Division' }}
                                                </p>
                                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                    Order {{ $division->order ?? '—' }}
                                                </p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 text-sm text-gray-600 dark:text-gray-300">
                                        {{ $division->workDivision?->name ?? 'Not linked' }}
                                    </td>
                                    <td class="px-6 py-4 text-center text-sm text-gray-600 dark:text-gray-300">
                                        {{ $taskCount }}
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm font-semibold text-gray-900 dark:text-white">
                                        {{ $this->formatCurrency($taskTotal) }}
                                    </td>
                                </tr>

                                <tr x-show="open" x-cloak wire:key="division-{{ $division->id ?? $loop->index }}-details">
                                    <td colspan="4" class="bg-gray-50 px-6 py-4 dark:bg-gray-900/20">
                                        @if ($division->tasks->isEmpty())
                                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                                No tasks recorded for this division yet.
                                            </p>
                                        @else
                                            <div class="space-y-4">
                                                <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300">
                                                    Tasks in {{ $division->name ?? 'this division' }}
                                                </h3>
                                                <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
                                                    <table class="w-full text-sm">
                                                        <thead class="bg-gray-100 text-left text-xs font-semibold uppercase tracking-wide text-gray-500 dark:bg-gray-900/40 dark:text-gray-400">
                                                            <tr>
                                                                <th class="px-4 py-3">Task</th>
                                                                <th class="px-4 py-3 text-right">Quantity</th>
                                                                <th class="px-4 py-3 text-right">Unit Price</th>
                                                                <th class="px-4 py-3 text-right">Total</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                                            @foreach ($division->tasks as $task)
                                                                @php
                                                                    $hasChildren = $task->materials->isNotEmpty() || $task->tools->isNotEmpty();
                                                                @endphp
                                                                <tr
                                                                    x-data="{ openTask: false }"
                                                                    wire:key="task-{{ $task->id ?? $loop->parent->parent->index . '-' . $loop->index }}"
                                                                    class="bg-white dark:bg-gray-900/40"
                                                                >
                                                                    <td class="px-4 py-3">
                                                                        <div class="flex items-start gap-3">
                                                                            @if ($hasChildren)
                                                                                <button
                                                                                    type="button"
                                                                                    x-on:click="openTask = !openTask"
                                                                                    class="mt-1 flex h-6 w-6 items-center justify-center rounded-full border border-gray-200 bg-white text-gray-500 transition hover:border-primary-400 hover:text-primary-600 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-700 dark:bg-gray-900"
                                                                                    aria-label="Toggle resources for {{ $task->name ?? 'task' }}"
                                                                                >
                                                                                    <svg
                                                                                        class="h-3.5 w-3.5 transition-transform duration-200"
                                                                                        x-bind:class="{ 'rotate-180': openTask }"
                                                                                        xmlns="http://www.w3.org/2000/svg"
                                                                                        fill="none"
                                                                                        viewBox="0 0 24 24"
                                                                                        stroke-width="1.5"
                                                                                        stroke="currentColor"
                                                                                    >
                                                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                                                                                    </svg>
                                                                                </button>
                                                                            @else
                                                                                <span class="mt-1 flex h-6 w-6 items-center justify-center text-xs text-gray-300 dark:text-gray-600">•</span>
                                                                            @endif
                                                                            <div>
                                                                                <p class="font-medium text-gray-900 dark:text-white">
                                                                                    {{ $task->name ?? 'Untitled Task' }}
                                                                                </p>
                                                                                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                                                    {{ $task->workItem?->name ?? 'No work item linked' }}
                                                                                    @if (! is_null($task->order))
                                                                                        • Order {{ $task->order }}
                                                                                    @endif
                                                                                </p>
                                                                            </div>
                                                                        </div>
                                                                    </td>
                                                                    <td class="px-4 py-3 text-right text-sm text-gray-600 dark:text-gray-300">
                                                                        {{ $task->quantity ?? '—' }}
                                                                        <span class="text-xs text-gray-400 dark:text-gray-500">
                                                                            {{ $task->unit?->code ?? '' }}
                                                                        </span>
                                                                    </td>
                                                                    <td class="px-4 py-3 text-right text-sm text-gray-600 dark:text-gray-300">
                                                                        {{ $this->formatCurrency($task->unit_price) }}
                                                                    </td>
                                                                    <td class="px-4 py-3 text-right text-sm font-semibold text-gray-900 dark:text-white">
                                                                        {{ $this->formatCurrency($task->total_price) }}
                                                                    </td>
                                                                </tr>

                                                                @if ($hasChildren)
                                                                    <tr x-show="openTask" x-cloak wire:key="task-{{ $task->id ?? $loop->parent->parent->index . '-' . $loop->index }}-resources">
                                                                        <td colspan="4" class="bg-gray-50 px-6 py-4 dark:bg-gray-900/60">
                                                                            <div class="grid gap-6 md:grid-cols-2">
                                                                                <div>
                                                                                    <h4 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                                                                        Materials ({{ $task->materials->count() }})
                                                                                    </h4>
                                                                                    @if ($task->materials->isEmpty())
                                                                                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                                                                            No materials recorded for this task.
                                                                                        </p>
                                                                                    @else
                                                                                        <ul class="mt-3 space-y-2">
                                                                                            @foreach ($task->materials as $material)
                                                                                                <li class="flex items-start justify-between gap-4 rounded-lg border border-gray-200 bg-white px-4 py-3 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                                                                                                    <div>
                                                                                                        <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                                                                                            {{ $material->material_name ?? 'Material' }}
                                                                                                        </p>
                                                                                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                                                                            {{ $material->material_code ?? '—' }} •
                                                                                                            {{ $material->quantity ?? '—' }}
                                                                                                            {{ $material->unit_name ?? '' }}
                                                                                                        </p>
                                                                                                    </div>
                                                                                                    <div class="text-right">
                                                                                                        <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                                                                                            {{ $this->formatCurrency($material->total_price) }}
                                                                                                        </p>
                                                                                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                                                                            Unit {{ $this->formatCurrency($material->unit_price) }}
                                                                                                        </p>
                                                                                                    </div>
                                                                                                </li>
                                                                                            @endforeach
                                                                                        </ul>
                                                                                    @endif
                                                                                </div>
                                                                                <div>
                                                                                    <h4 class="text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">
                                                                                        Tools ({{ $task->tools->count() }})
                                                                                    </h4>
                                                                                    @if ($task->tools->isEmpty())
                                                                                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">
                                                                                            No tools recorded for this task.
                                                                                        </p>
                                                                                    @else
                                                                                        <ul class="mt-3 space-y-2">
                                                                                            @foreach ($task->tools as $tool)
                                                                                                <li class="flex items-start justify-between gap-4 rounded-lg border border-gray-200 bg-white px-4 py-3 shadow-sm dark:border-gray-700 dark:bg-gray-900">
                                                                                                    <div>
                                                                                                        <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                                                                                            {{ $tool->tool_name ?? 'Tool' }}
                                                                                                        </p>
                                                                                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                                                                            {{ $tool->tool_code ?? '—' }} •
                                                                                                            {{ $tool->quantity ?? '—' }}
                                                                                                            {{ $tool->unit_name ?? '' }}
                                                                                                        </p>
                                                                                                    </div>
                                                                                                    <div class="text-right">
                                                                                                        <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                                                                                            {{ $this->formatCurrency($tool->total_price) }}
                                                                                                        </p>
                                                                                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                                                                                            Unit {{ $this->formatCurrency($tool->unit_price) }}
                                                                                                        </p>
                                                                                                    </div>
                                                                                                </li>
                                                                                            @endforeach
                                                                                        </ul>
                                                                                    @endif
                                                                                </div>
                                                                            </div>
                                                                        </td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>
    </div>
</x-filament-panels::page>
