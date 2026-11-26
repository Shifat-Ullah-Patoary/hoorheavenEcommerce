
@extends('layouts.admin')

@section('admin-content')

<div class="min-h-0 flex-1 overflow-y-auto bg-slate-50">

    <div class="mx-auto max-w-6xl px-3 py-5 sm:px-6 sm:py-8 lg:px-8">

        {{-- PAGE HEADER --}}
        <div class="mb-6">
            <h1 class="text-2xl font-bold text-slate-800 sm:text-3xl">
                Policy Settings
            </h1>

            <p class="mt-2 text-sm text-slate-500">
                Manage your Privacy Policy, Refund Policy and Terms & Conditions.
            </p>
        </div>

        {{-- MAIN CARD --}}
        <div class="overflow-hidden rounded-2xl border border-rose-100 bg-white shadow-sm">

            {{-- TABS --}}
            <div class="flex overflow-x-auto border-b border-rose-100 bg-white">

                @foreach([
                    'privacy' => 'Privacy Policy',
                    'refund' => 'Refund Policy',
                    'terms' => 'Terms & Conditions',
                ] as $type => $tabTitle)

                    <button type="button"
                        data-policy-tab="{{ $type }}"
                        class="policy-tab shrink-0 border-b-2 px-5 py-4 text-sm font-semibold transition sm:px-7
                        {{ $loop->first
                            ? 'border-rose-500 text-rose-600'
                            : 'border-transparent text-slate-500 hover:text-rose-600' }}">

                        {{ $tabTitle }}

                    </button>

                @endforeach

            </div>

            {{-- FORM --}}
            <form method="POST"
                action="{{ route('admin.footer.policies.update') }}"
                id="policySettingsForm">

                @csrf

                @foreach([
                    'privacy' => 'Privacy Policy',
                    'refund' => 'Refund Policy',
                    'terms' => 'Terms & Conditions',
                ] as $type => $defaultTitle)

                    @php
                        $policy = $policies->get($type);
                    @endphp

                    <div data-policy-panel="{{ $type }}"
                        class="policy-panel {{ $loop->first ? '' : 'hidden' }}">

                        <div class="space-y-6 p-4 sm:p-6 lg:p-8">

                            {{-- POLICY TITLE --}}
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                    Policy Title
                                </label>

                                <input type="text"
                                    name="policies[{{ $type }}][title]"
                                    value="{{ old("policies.$type.title", $policy->title) }}"
                                    required
                                    placeholder="Enter policy title"
                                    class="w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-rose-400 focus:ring-2 focus:ring-rose-100">
                            </div>

                            {{-- INTRODUCTION --}}
                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                    Introduction
                                </label>

                                <textarea
                                    name="policies[{{ $type }}][introduction]"
                                    rows="4"
                                    placeholder="Write your policy introduction..."
                                    class="w-full resize-y rounded-xl border border-slate-200 px-4 py-3 text-sm leading-6 outline-none transition focus:border-rose-400 focus:ring-2 focus:ring-rose-100">{{ old("policies.$type.introduction", $policy->introduction) }}</textarea>
                            </div>

                            {{-- POLICY SECTIONS --}}
                            <div>

                                <div class="mb-4 flex items-center justify-between gap-3">

                                    <div>
                                        <h2 class="text-base font-bold text-slate-800">
                                            Policy Sections
                                        </h2>

                                        <p class="mt-1 text-xs text-slate-500">
                                            Add your own section titles and descriptions.
                                        </p>
                                    </div>

                                    <button type="button"
                                        data-add-section="{{ $type }}"
                                        class="inline-flex shrink-0 items-center gap-2 rounded-xl bg-rose-500 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-600">

                                        <span class="text-lg leading-none">+</span>
                                        Add Section

                                    </button>

                                </div>

                                <div data-section-container="{{ $type }}"
                                    class="space-y-4">

                                    @foreach($policy->sections as $section)

                                        <div class="policy-section rounded-xl border border-slate-200 bg-white p-4 sm:p-5">

                                            {{-- Keep original database ID --}}
                                            <input type="hidden"
                                                name="policies[{{ $type }}][sections][{{ $section->id }}][id]"
                                                value="{{ $section->id }}">

                                            <div class="mb-4 flex items-center justify-between">

                                                <h3 class="section-number text-sm font-bold text-slate-700">
                                                    Section {{ $loop->iteration }}
                                                </h3>

                                                <button type="button"
                                                    class="delete-section rounded-lg px-3 py-1.5 text-xs font-semibold text-red-500 transition hover:bg-red-50">

                                                    Delete

                                                </button>

                                            </div>

                                            <div class="space-y-4">

                                                {{-- SECTION TITLE --}}
                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">
                                                        Section Title
                                                    </label>

                                                    <input type="text"
                                                        name="policies[{{ $type }}][sections][{{ $section->id }}][title]"
                                                        value="{{ $section->title }}"
                                                        required
                                                        placeholder="Enter section title"
                                                        class="section-title-input w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-rose-400 focus:ring-2 focus:ring-rose-100">
                                                </div>

                                                {{-- DESCRIPTION --}}
                                                <div>
                                                    <label class="mb-2 block text-sm font-medium text-slate-700">
                                                        Description
                                                    </label>

                                                    <textarea
                                                        name="policies[{{ $type }}][sections][{{ $section->id }}][description]"
                                                        rows="5"
                                                        required
                                                        placeholder="Write your section description..."
                                                        class="section-description-input w-full resize-y rounded-xl border border-slate-200 px-4 py-3 text-sm leading-6 outline-none transition focus:border-rose-400 focus:ring-2 focus:ring-rose-100">{{ $section->description }}</textarea>
                                                </div>

                                            </div>

                                        </div>

                                    @endforeach

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach

                {{-- SAVE BUTTON --}}
                <div class="border-t border-rose-100 bg-slate-50 px-4 py-4 sm:px-6">

                    <div class="flex justify-end">

                        <button type="submit"
                            class="inline-flex items-center justify-center rounded-xl bg-rose-500 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-rose-600 active:scale-[0.98]">

                            Save Policies

                        </button>

                    </div>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection


@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    // =====================================================
    // TAB SWITCHING
    // =====================================================

    const tabs = document.querySelectorAll('[data-policy-tab]');
    const panels = document.querySelectorAll('[data-policy-panel]');

    tabs.forEach(tab => {

        tab.addEventListener('click', function () {

            const selectedPolicy = this.dataset.policyTab;

            tabs.forEach(item => {
                item.classList.remove('border-rose-500', 'text-rose-600');
                item.classList.add('border-transparent', 'text-slate-500');
            });

            this.classList.remove('border-transparent', 'text-slate-500');
            this.classList.add('border-rose-500', 'text-rose-600');

            panels.forEach(panel => {
                panel.classList.toggle(
                    'hidden',
                    panel.dataset.policyPanel !== selectedPolicy
                );
            });

        });

    });


    // =====================================================
    // UPDATE SECTION NUMBERS
    // =====================================================

    function updateSectionNumbers(container) {

        const sections = container.querySelectorAll('.policy-section');

        sections.forEach((section, index) => {

            section.querySelector('.section-number').textContent =
                'Section ' + (index + 1);

            // Do not change database IDs or input names here.

        });

    }


    // =====================================================
    // ADD SECTION
    // =====================================================

    let newSectionCounter = 0;

    document.querySelectorAll('[data-add-section]').forEach(button => {

        button.addEventListener('click', function () {

            const policyType = this.dataset.addSection;

            const container = document.querySelector(
                `[data-section-container="${policyType}"]`
            );

            const newKey = 'new_' + (++newSectionCounter);

            const section = document.createElement('div');

            section.className =
                'policy-section rounded-xl border border-slate-200 bg-white p-4 sm:p-5';

            section.innerHTML = `

                <div class="mb-4 flex items-center justify-between">

                    <h3 class="section-number text-sm font-bold text-slate-700">
                        Section
                    </h3>

                    <button type="button"
                        class="delete-section rounded-lg px-3 py-1.5 text-xs font-semibold text-red-500 transition hover:bg-red-50">
                        Delete
                    </button>

                </div>

                <div class="space-y-4">

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Section Title
                        </label>

                        <input type="text"
                            name="policies[${policyType}][sections][${newKey}][title]"
                            required
                            placeholder="Enter section title"
                            class="section-title-input w-full rounded-xl border border-slate-200 px-4 py-3 text-sm outline-none transition focus:border-rose-400 focus:ring-2 focus:ring-rose-100">
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-slate-700">
                            Description
                        </label>

                        <textarea
                            name="policies[${policyType}][sections][${newKey}][description]"
                            rows="5"
                            required
                            placeholder="Write your section description..."
                            class="section-description-input w-full resize-y rounded-xl border border-slate-200 px-4 py-3 text-sm leading-6 outline-none transition focus:border-rose-400 focus:ring-2 focus:ring-rose-100"></textarea>
                    </div>

                </div>

            `;

            container.appendChild(section);

            updateSectionNumbers(container);

            section.querySelector('.section-title-input').focus();

        });

    });


    // =====================================================
    // DELETE SECTION
    // Works for existing and newly added sections
    // =====================================================

    document.querySelectorAll('[data-section-container]').forEach(container => {

        container.addEventListener('click', function (event) {

            const deleteButton = event.target.closest('.delete-section');

            if (!deleteButton) return;

            const section = deleteButton.closest('.policy-section');

            if (!section) return;

            section.remove();

            updateSectionNumbers(container);

        });

    });


    // =====================================================
    // INITIAL SECTION NUMBERS
    // =====================================================

    document.querySelectorAll('[data-section-container]').forEach(container => {
        updateSectionNumbers(container);
    });

});
</script>

@endpush
