<template>
    <Head title="Create scores for one student" />

    <AuthenticatedLayout>
        <div class="py-4 bg-sky-30 rounded-lg border">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white p-6 shadow-sm sm:rounded-lg">
                    <h2 class="text-base font-semibold leading-7 text-gray-900">
                        Create scores for one student
                    </h2>
                    <p class="mt-1 text-sm text-gray-600">
                        Add one or more subject scores for the selected student.
                    </p>

                    <form class="mt-8" @submit.prevent="submit">
                        <div class="grid grid-cols-1 gap-6 sm:grid-cols-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-900">Class</label>
                                <select v-model="form.sub_grade_id" @change="loadStudents" class="mt-2 block w-full rounded-md border-gray-300 sm:text-sm">
                                    <option value="">...</option>
                                    <option v-for="grade in grades" :key="grade.id" :value="grade.id">{{ grade.full_name }}</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-900">Year</label>
                                <select v-model="form.year" @change="loadStudents" class="mt-2 block w-full rounded-md border-gray-300 sm:text-sm">
                                    <option value="">...</option>
                                    <option v-for="year in years" :key="year.id" :value="year.name">{{ year.name }}</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-900">Exam Type</label>
                                <select v-model="form.type_id" class="mt-2 block w-full rounded-md border-gray-300 sm:text-sm">
                                    <option value="">...</option>
                                    <option v-for="type in types" :key="type.id" :value="type.id">{{ type.name }}</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-900">Teacher</label>
                                <select v-model="form.teacher_id" class="mt-2 block w-full rounded-md border-gray-300 sm:text-sm">
                                    <option value="">...</option>
                                    <option v-for="teacher in teachers" :key="teacher.id" :value="teacher.id">{{ teacher.name }}</option>
                                </select>
                            </div>

                            <div class="sm:col-span-2">
                                <label class="block text-sm font-medium text-gray-900">Search student</label>
                                <input v-model="studentSearch" type="search" placeholder="ID number, name or email" class="mt-2 block w-full rounded-md border-gray-300 sm:text-sm" />
                            </div>

                            <div class="sm:col-span-6">
                                <label class="block text-sm font-medium text-gray-900">Student</label>
                                <select v-model="form.student_id" class="mt-2 block w-full rounded-md border-gray-300 sm:text-sm">
                                    <option value="">Select student</option>
                                    <option v-for="student in filteredStudents" :key="student.id" :value="student.id">
                                        {{ student.id_number }} - {{ student.name }} {{ student.father_name }}
                                    </option>
                                </select>
                                <p v-if="errors.student_id" class="mt-2 text-sm text-red-500">{{ errors.student_id }}</p>
                            </div>

                            <div class="sm:col-span-6">
                                <label class="block text-sm font-medium text-gray-900">Add subject</label>
                                <div class="mt-2 flex gap-2">
                                    <select v-model="subjectToAdd" class="block flex-1 rounded-md border-gray-300 sm:text-sm">
                                        <option value="">Select subject</option>
                                        <option v-for="subject in availableSubjects" :key="subject.id" :value="subject.id">{{ subject.name }}</option>
                                    </select>
                                    <button type="button" @click="addSubject" class="rounded-md bg-gray-700 px-3 py-2 text-sm font-semibold text-white">Add</button>
                                </div>
                                <p v-if="errors.scores" class="mt-2 text-sm text-red-500">{{ errors.scores }}</p>
                            </div>
                        </div>

                        <div v-if="form.scores.length" class="mt-8 overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-3 py-3 text-left text-xs font-medium text-gray-500">Subject</th>
                                        <th v-for="field in fields" :key="field.key" class="px-3 py-3 text-left text-xs font-medium text-gray-500">{{ field.name }}</th>
                                        <th class="px-3 py-3"></th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-200 bg-white">
                                    <tr v-for="(score, index) in form.scores" :key="score.subject_id">
                                        <td class="px-3 py-3 text-sm text-gray-900">{{ subjectName(score.subject_id) }}</td>
                                        <td v-for="field in fields" :key="field.key" class="px-3 py-3">
                                            <input v-model="score[field.key]" @input="updateTotal(score)" type="number" min="0" step="0.01" :max="scoreLimits[field.key]" :placeholder="`0 - ${scoreLimits[field.key]}`" class="w-24 rounded-md border-gray-300 text-sm" />
                                        </td>
                                        <td class="px-3 py-3">
                                            <button type="button" @click="removeSubject(index)" class="text-sm text-red-600">Remove</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-6 flex justify-end">
                            <button type="submit" :disabled="saving || !form.scores.length" class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white disabled:cursor-not-allowed disabled:opacity-50">
                                {{ saving ? 'Saving...' : 'Save scores' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Swal from 'sweetalert2';
import axios from 'axios';
import { computed, reactive, ref } from 'vue';
import { Head } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3';

const props = defineProps([
    'grades', 'years', 'teachers', 'subjects', 'types', 'errors',
    'skippedSubjects', 'midtermScores', 'finalScores',
]);

const form = reactive({
    student_id: '', sub_grade_id: '', teacher_id: '', year: '', type_id: '', scores: [],
});

const students = ref([]);
const studentSearch = ref('');
const subjectToAdd = ref('');
const saving = ref(false);

const fields = [
    { key: 'written', name: 'Written' },
    { key: 'oral', name: 'Oral' },
    { key: 'attendance', name: 'Attendance' },
    { key: 'activity', name: 'Activity' },
    { key: 'homework', name: 'Homework' },
    { key: 'evaluation', name: 'Evaluation' },
    { key: 'total', name: 'Total' },
];

const scoreLimits = computed(() => form.type_id == 1 ? props.midtermScores : props.finalScores);

const availableSubjects = computed(() => props.subjects.filter(subject =>
    !props.skippedSubjects.some(skipped =>
        skipped.sub_grade_id == form.sub_grade_id && skipped.year == form.year && skipped.subject_id == subject.id
    ) && !form.scores.some(score => score.subject_id == subject.id)
));

const filteredStudents = computed(() => {
    const search = studentSearch.value.toLowerCase().trim();
    if (!search) return students.value;

    return students.value.filter(student =>
        [student.id_number, student.name, student.father_name, student.email]
            .filter(Boolean)
            .some(value => String(value).toLowerCase().includes(search))
    );
});

function loadStudents() {
    form.student_id = '';
    form.scores = [];

    if (!form.sub_grade_id || !form.year) {
        students.value = [];
        return;
    }

    axios.post(route('get-students'), {
        grade_id: form.sub_grade_id,
        year: form.year,
    }).then(response => {
        students.value = response.data.data;
    });
}

function addSubject() {
    if (!subjectToAdd.value) return;

    form.scores.push({
        subject_id: subjectToAdd.value,
        written: 0, oral: 0, attendance: 0, activity: 0,
        homework: 0, evaluation: 0, total: 0,
    });
    subjectToAdd.value = '';
}

function removeSubject(index) {
    form.scores.splice(index, 1);
}

function subjectName(subjectId) {
    return props.subjects.find(subject => subject.id == subjectId)?.name;
}

function updateTotal(score) {
    score.total = ['written', 'oral', 'attendance', 'activity', 'homework', 'evaluation']
        .reduce((total, field) => total + Number(score[field] || 0), 0);
}

function submit() {
    if (saving.value) return;

    saving.value = true;
    router.post(route('student-score.store-single-student'), form, {
        onSuccess: () => {
            Swal.fire('Created', 'Student subject scores have been saved successfully.', 'success');
            form.scores = [];
        },
        onFinish: () => saving.value = false,
    });
}
</script>
