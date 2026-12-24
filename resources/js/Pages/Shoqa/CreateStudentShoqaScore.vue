<template>

    <Head title="Create student's shoqa" />

    <AuthenticatedLayout>
        <!-- Student List -->
        <div class="mb-2">

            <p>You can create student's attendace shoqa by attendance log</p>
            <div class="space-y-9 divide-y divide-gray-200">
                <form @submit.prevent="submit">
                    <div
                        class="mt-6  grid xs:grid-cols-2 gap-y-8 sm:grid-cols-6 md:grid-cols-6 sm:gap-x-6 lg:grid-cols-10 xl:gap-x-8 mr-2">
                        <div class="sm:col-span-2">
                            <div class="mt-1 rounded-md shadow-sm flex">
                                <select name="year" v-model="form.year" @change="loadPreview"
                                    class="focus:ring-indigo-500 focus:border-indigo-500 flex-grow block w-full min-w-0 rounded-md sm:text-sm border-gray-300">
                                    <option value=""> Select Year </option>
                                    <option v-for="year in years" :value="year.name" :key="year">
                                        {{ year . name }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="sm:col-span-2">
                            <div class="mt-1 rounded-md shadow-sm flex">
                                <select name="sub_grade_id" id="grade" v-model="form.sub_grade_id" @change="loadPreview"
                                    class="focus:ring-indigo-500 focus:border-indigo-500 flex-grow block w-full min-w-0 rounded-md sm:text-sm border-gray-300">
                                    <option value=""> Select Grade </option>
                                    <option v-for="grade in subGrades" :value="grade.id" :key="grade">
                                        {{ grade . full_name }}</option>
                                </select>
                            </div>
                        </div>
                        <div class="sm:col-span-2">
                            <div class="mt-1 rounded-md shadow-sm flex">
                                <select name="type" v-model="form.type" @change="loadPreview"
                                    class="focus:ring-indigo-500 focus:border-indigo-500 flex-grow block w-full min-w-0 rounded-md sm:text-sm border-gray-300">
                                    <option value="">Select Exam</option>
                                    <option v-for="examType in examTypes" :value="examType.id" :key="examType">
                                        {{ examType . name }}</option>
                                </select>
                            </div>
                        </div>

                        <div class="sm:col-span-2" v-if="form.type && form.year && form.sub_grade_id">
                            <div class="mt-1 rounded-md shadow-sm flex">
                                <button type="submit" :disabled="loading || !preview"
                                    class="rounded-md bg-indigo-600 px-3 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-indigo-600">Generate</button>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
        <div v-if="preview" class="mt-6 space-y-4 rounded-lg border bg-white p-4 shadow-sm">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                <div class="rounded bg-gray-50 p-3"><span class="text-sm text-gray-500">Students in class</span><strong class="block text-xl">{{ preview.student_count }}</strong></div>
                <div class="rounded bg-gray-50 p-3"><span class="text-sm text-gray-500">Students with attendance logs</span><strong class="block text-xl">{{ preview.students_with_logs }}</strong></div>
                <div class="rounded bg-gray-50 p-3"><span class="text-sm text-gray-500">Existing Shoqa records</span><strong class="block text-xl">{{ preview.students_with_records }}</strong></div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm">
                    <thead class="bg-gray-50"><tr><th class="px-3 py-2 text-left">No.</th><th class="px-3 py-2 text-left">Student</th><th class="px-3 py-2 text-left">ID</th><th class="px-3 py-2 text-left">Attendance logs</th><th class="px-3 py-2 text-left">Class hours</th><th class="px-3 py-2 text-left">Present</th><th class="px-3 py-2 text-left">Absent</th><th class="px-3 py-2 text-left">Existing record</th></tr></thead>
                    <tbody class="divide-y divide-gray-200">
                        <tr v-for="(student, index) in preview.students" :key="student.id">
                            <td class="px-3 py-2">{{ index + 1 }}</td><td class="px-3 py-2">{{ student.name }}</td><td class="px-3 py-2">{{ student.id_number || 'not-set' }}</td><td class="px-3 py-2">{{ student.attendance_logs }}</td><td class="px-3 py-2">{{ student.record?.total_class_hours ?? '—' }}</td><td class="px-3 py-2">{{ student.record?.present ?? '—' }}</td><td class="px-3 py-2">{{ student.record?.absent ?? '—' }}</td><td class="px-3 py-2">{{ student.has_record ? 'Yes' : 'No' }}</td>
                        </tr>
                        <tr v-if="!preview.students.length"><td colspan="8" class="px-3 py-4 text-center text-gray-500">No active students found in this class.</td></tr>
                    </tbody>
                </table>
            </div>
        </div>
        <div v-if="loading" class="mt-4 text-sm text-gray-500">Checking students and existing records...</div>
        <div v-if="error" class="mt-4 text-sm text-red-600">{{ error }}</div>
        <div class="align-middle min-w-full overflow-x-auto shadow overflow-hidden sm:rounded-lg">
        </div>

    </AuthenticatedLayout>
</template>
<script setup>
    import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
    import Swal from 'sweetalert2'
    import {
        Menu,
        MenuButton,
        MenuItem,
        MenuItems
    } from '@headlessui/vue'
    import {
        ChevronDownIcon
    } from '@heroicons/vue/20/solid'
    import {
        router
    } from '@inertiajs/vue3';
    import {
        computed,
        defineComponent,
        reactive,
        ref
    } from 'vue'
    import {
        Head,
        Link
    } from '@inertiajs/vue3';
    import debounce from 'lodash.debounce'
    import {
        watch
    } from 'vue';
    import axios from 'axios';

    const props = defineProps(['examTypes', 'subGrades', 'years']);


    const form = reactive({
        year: '',
        sub_grade_id: '',
        type: '',
    });

    const preview = ref(null);
    const loading = ref(false);
    const error = ref('');

    async function loadPreview() {
        preview.value = null;
        error.value = '';
        if (!form.year || !form.sub_grade_id || !form.type) return;

        loading.value = true;
        try {
            const response = await axios.get(route('student-shoqa-score.preview'), { params: form });
            preview.value = response.data;
        } catch (exception) {
            error.value = exception.response?.data?.message || 'Unable to load the class preview.';
        } finally {
            loading.value = false;
        }
    }

    function submit() {

        router.post(route(`general-attendance-score`), form, {
            forceFormData: true,
            onSuccess: () => Swal.fire('Created', 'Attendance has been successfully created.'),
        })
    }
</script>
