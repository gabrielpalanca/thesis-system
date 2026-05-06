@extends('layouts.admin')

@section('title', 'Academic Rules')

@section('content')
<div class="bg-white rounded-lg shadow p-6">
    <div class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold">Academic Rules</h2>
        <a href="{{ route('admin.rules.create') }}" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg">
            <i class="fas fa-plus mr-2"></i> Add New Rule
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6">
            {{ session('success') }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Code</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Type</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Priority</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($rules as $rule)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap font-mono">{{ $rule->rule_code }}</td>
                    @php
                        $displayRuleName = $rule->rule_name;
                        if ($rule->rule_name === 'Minimum Grade Requirement') {
                            $courseRuleLabels = [
                                'BSCS' => 'BSCS Minimum Grade Requirement (75%)',
                                'BSBA HR' => 'BSBA HR Minimum Grade Requirement (83%)',
                                'BSBA MM' => 'BSBA MM Minimum Grade Requirement (83%)',
                            ];
                            $displayRuleName = $courseRuleLabels[$rule->applicable_to] ?? $rule->rule_name;
                        }
                    @endphp
                    <td class="px-6 py-4">{{ $displayRuleName }}</td>
                    <td class="px-6 py-4">{{ $rule->rule_type }}</td>
                    <td class="px-6 py-4">{{ $rule->priority }}</td>
                    <td class="px-6 py-4">
                        @if($rule->is_active)
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Active</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">Inactive</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <a href="{{ route('admin.rules.edit', $rule->id) }}" class="text-yellow-600 hover:text-yellow-900 mr-3">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('admin.rules.destroy', $rule->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Delete this rule?')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">
                        No academic rules found. <a href="{{ route('admin.rules.create') }}" class="text-red-600 hover:underline">Create one now</a>.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $rules->links() }}
    </div>
</div>
@endsection