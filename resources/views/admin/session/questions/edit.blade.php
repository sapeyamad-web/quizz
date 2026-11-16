<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium uppercase tracking-[0.2em] text-indigo-600">Edit question</p>
            <h2 class="mt-2 text-2xl font-bold text-slate-900">Edit soal</h2>
            <p class="mt-1 text-sm text-slate-600">{{ $examSession->title }}</p>
        </div>
    </x-slot>

    <div class="mx-auto max-w-4xl px-4 py-10 sm:px-6 lg:px-8">
        <form method="POST" action="{{ route('admin.sessions.questions.update', [$examSession, $question]) }}" enctype="multipart/form-data" class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-sm">
            @csrf
            @method('PATCH')

            <div class="space-y-6 p-8">
                <div>
                    <label for="question_text" class="mb-2 block text-sm font-medium text-slate-700">Pertanyaan</label>
                    <textarea id="question_text" name="question_text" rows="4" required class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none">{{ old('question_text', $question->question_text) }}</textarea>
                    <x-input-error :messages="$errors->get('question_text')" class="mt-2" />
                </div>

                <div class="grid gap-6 sm:grid-cols-2">
                    <div>
                        <label for="question_type" class="mb-2 block text-sm font-medium text-slate-700">Tipe soal</label>
                        <select id="question_type" name="question_type" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none">
                            <option value="multiple_choice" @selected(old('question_type', $question->question_type) === 'multiple_choice')>Pilihan ganda</option>
                            <option value="essay" @selected(old('question_type', $question->question_type) === 'essay')>Esai</option>
                        </select>
                        <x-input-error :messages="$errors->get('question_type')" class="mt-2" />
                    </div>
                    <div>
                        <label for="points" class="mb-2 block text-sm font-medium text-slate-700">Poin soal</label>
                        <input id="points" type="number" name="points" min="1" max="100" value="{{ old('points', $question->points) }}" class="w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-indigo-500 focus:outline-none">
                        <x-input-error :messages="$errors->get('points')" class="mt-2" />
                    </div>
                </div>

                <div>
                    <label for="image" class="mb-2 block text-sm font-medium text-slate-700">Gambar pendukung (opsional)</label>
                    @if ($question->image_path)
                        <div class="mb-3 flex flex-wrap items-center gap-4">
                            <img src="{{ Storage::disk('public')->url($question->image_path) }}" alt="Gambar soal" class="max-h-40 rounded-xl object-contain">
                            <label class="inline-flex items-center gap-2 text-sm text-slate-600">
                                <input type="checkbox" name="remove_image" value="1" class="rounded border-slate-300 text-rose-600 focus:ring-rose-500">
                                Hapus gambar saat ini
                            </label>
                        </div>
                    @endif
                    <input id="image" type="file" name="image" accept="image/*" class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-3 text-slate-900 file:mr-4 file:rounded-lg file:border-0 file:bg-indigo-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white">
                    <x-input-error :messages="$errors->get('image')" class="mt-2" />
                </div>

                <div id="multiple-choice-options" class="space-y-3">
                    <div class="flex items-center justify-between gap-4">
                        <h3 class="text-sm font-medium text-slate-700">Pilihan jawaban</h3>
                        <button id="add-choice" type="button" class="rounded-lg border border-indigo-200 px-3 py-2 text-xs font-semibold text-indigo-700 transition hover:bg-indigo-50">Tambah pilihan</button>
                    </div>
                    <div id="choice-list" class="grid gap-3 md:grid-cols-2">
                        @foreach ($question->choices as $index => $choice)
                            <div class="choice-row rounded-2xl border border-slate-200 bg-slate-50 p-4">
                                <input type="hidden" name="choices[{{ $index }}][id]" value="{{ $choice->id }}">
                                <div class="mb-3 flex items-center justify-between gap-3">
                                    <label for="choice-{{ $choice->id }}" class="text-sm font-medium text-slate-700">Jawaban {{ $index + 1 }}</label>
                                    <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                                        <input type="checkbox" name="choices[{{ $index }}][is_correct]" value="1" @checked(old("choices.$index.is_correct", $choice->is_correct)) class="choice-field h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                                        Benar
                                    </label>
                                </div>
                                <input id="choice-{{ $choice->id }}" type="text" name="choices[{{ $index }}][text]" value="{{ old("choices.$index.text", $choice->choice_text) }}" required class="choice-field w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-indigo-500 focus:outline-none">
                            </div>
                        @endforeach
                    </div>
                    <x-input-error :messages="$errors->get('choices')" class="mt-2" />
                    <x-input-error :messages="$errors->get('choices.*.text')" class="mt-2" />
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-200 bg-slate-50 px-8 py-5">
                <a href="{{ route('admin.sessions.show', $examSession) }}" class="rounded-xl border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-100">Batal</a>
                <button type="submit" class="rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 px-5 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-500/20 hover:from-indigo-500 hover:to-violet-500">Simpan perubahan</button>
            </div>
        </form>
    </div>

    <script>
        const questionTypeSelect = document.getElementById('question_type');
        const choiceList = document.getElementById('choice-list');
        const choiceFields = document.getElementById('multiple-choice-options');
        const addChoiceButton = document.getElementById('add-choice');
        let nextChoiceIndex = {{ $question->choices->count() }};

        function addChoice() {
            const index = nextChoiceIndex++;
            const row = document.createElement('div');
            row.className = 'choice-row rounded-2xl border border-slate-200 bg-slate-50 p-4';
            row.innerHTML = `
                <div class="mb-3 flex items-center justify-between gap-3">
                    <label for="new-choice-${index}" class="text-sm font-medium text-slate-700">Jawaban ${index + 1}</label>
                    <label class="inline-flex items-center gap-2 text-xs text-slate-600">
                        <input type="checkbox" name="choices[${index}][is_correct]" value="1" class="choice-field h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        Benar
                    </label>
                </div>
                <input id="new-choice-${index}" type="text" name="choices[${index}][text]" required class="choice-field w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-slate-900 focus:border-indigo-500 focus:outline-none">
            `;
            choiceList.appendChild(row);
            updateQuestionTypeFields();
        }

        function updateQuestionTypeFields() {
            const isEssay = questionTypeSelect.value === 'essay';
            choiceFields.classList.toggle('hidden', isEssay);
            choiceFields.querySelectorAll('.choice-field').forEach((input) => {
                input.disabled = isEssay;
            });

            if (!isEssay && choiceList.querySelectorAll('.choice-row').length < 2) {
                while (choiceList.querySelectorAll('.choice-row').length < 2) {
                    addChoice();
                }
            }
        }

        addChoiceButton.addEventListener('click', addChoice);
        questionTypeSelect.addEventListener('change', updateQuestionTypeFields);
        updateQuestionTypeFields();
    </script>
</x-app-layout>
