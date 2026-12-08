@include('partials.header')


<div class="bg-slate-100 font-sans">

<div class="min-h-screen flex">
    
@include('partials.navAdmin')

    <!-- MAIN CONTENT -->

<div class="p-6 space-y-6">

    <div>
        <h1 class="text-2xl font-bold text-gray-800">
            Activity Log
        </h1>
        <p class="text-sm text-gray-500">
            Monitor activities performed by all system users.
        </p>
    </div>

    {{-- Statistics --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

        <div class="bg-white rounded-xl shadow-sm p-5">
            <p class="text-sm text-gray-500">Total Activities</p>
            <h2 class="text-3xl font-bold">
                {{ $totalActivities }}
            </h2>
        </div>

        <div class="bg-white rounded-xl shadow-sm p-5">
            <p class="text-sm text-gray-500">Today's Activities</p>
            <h2 class="text-3xl font-bold">
                {{ $todayActivities }}
            </h2>
        </div>

    </div>

    {{-- Search and Filters --}}
    <div class="bg-white rounded-xl shadow-sm p-5">

        <form method="GET"
              action="{{ route('admin.activityLogs') }}"
              class="grid grid-cols-1 md:grid-cols-4 gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search user or activity..."
                class="border rounded-lg px-3 py-2">

            <select name="role"
                    class="border rounded-lg px-3 py-2">
                <option value="">All Roles</option>
                <option value="admin"
                    @selected(request('role') == 'admin')>
                    Administrator
                </option>
                <option value="social_worker"
                    @selected(request('role') == 'social_worker')>
                    Social Worker
                </option>
                <option value="client"
                    @selected(request('role') == 'client')>
                    Client
                </option>
            </select>

            <input
                type="date"
                name="date"
                value="{{ request('date') }}"
                class="border rounded-lg px-3 py-2">

            <div class="flex gap-2">
                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded-lg">
                    Filter
                </button>

                <a href="{{ route('admin.activityLogs') }}"
                   class="border px-4 py-2 rounded-lg">
                    Clear
                </a>
            </div>

        </form>
    </div>

    {{-- Activity Table --}}
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">

        <div class="p-5 border-b">
            <h2 class="font-bold text-gray-800">
                Recent Activities
            </h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full text-sm text-left">

                <thead class="bg-gray-50 text-gray-600">
                    <tr>
                        <th class="p-4">Date & Time</th>
                        <th class="p-4">User Name</th>
                        <th class="p-4">Role</th>
                        <th class="p-4">Activity</th>
                        <th class="p-4">Description</th>
                    </tr>
                </thead>

                <tbody class="divide-y">

                    @forelse($activities as $activity)

                        <tr>
                            <td class="p-4">
                                {{ $activity->created_at->format('M d, Y') }}
                                <br>
                                <span class="text-gray-500">
                                    {{ $activity->created_at->format('h:i A') }}
                                </span>
                            </td>

                            <td class="p-4 font-medium">
                                {{ $activity->user_name }}
                            </td>

                            <td class="p-4">
                                @if($activity->user_role === 'admin')
                                    <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded-full">
                                        Administrator
                                    </span>
                                @elseif($activity->user_role === 'social_worker')
                                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded-full">
                                        Social Worker
                                    </span>
                                @elseif($activity->user_role === 'client')
                                    <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded-full">
                                        Client
                                    </span>
                                @else
                                    {{ $activity->user_role }}
                                @endif
                            </td>

                            <td class="p-4">
                                {{ $activity->action }}
                            </td>

                            <td class="p-4">
                                {{ $activity->description }}
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5"
                                class="p-6 text-center text-gray-500">
                                No activity records found.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="p-4">
            {{ $activities->links() }}
        </div>

    </div>

</div>

@include('partials.footer')