<template>

    <Head title="Student Results" />

    <AuthenticatedLayout>
        <!-- Student List -->
        <div class="mb-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <Menu as="div" class="relative inline-block text-left float-right">
                <div>
                    <MenuButton
                        class="inline-flex w-full justify-center gap-x-1.5 rounded-md bg-white px-3 py-2 text-sm font-semibold text-gray-900 shadow-sm ring-1 ring-inset ring-gray-300 hover:bg-gray-50">
                        Options
                        <ChevronDownIcon class="-mr-1 h-5 w-5 text-gray-400" aria-hidden="true" />
                    </MenuButton>
                </div>

                <transition enter-active-class="transition ease-out duration-100"
                    enter-from-class="transform opacity-0 scale-95" enter-to-class="transform opacity-100 scale-100"
                    leave-active-class="transition ease-in duration-75"
                    leave-from-class="transform opacity-100 scale-100" leave-to-class="transform opacity-0 scale-95">
                    <MenuItems
                        class="absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-md bg-white shadow-lg ring-1 ring-black ring-opacity-5 focus:outline-none">
                        <div class="py-1">
                            <MenuItem v-slot="{ active }">

                            <Link href="/student-result/create/multiple"
                                :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm']">
                            Upload Student Score</Link>
                            </MenuItem>
                            <MenuItem v-slot="{ active }">
                            <Link href="/student-result/create"
                                :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm']">
                            Create</Link>
                            </MenuItem>
                            <hr>

                            <MenuItem v-slot="{ active }" v-if="form.year">
                            <p @click="exportResultCard()"
                                :class="[active ? 'bg-gray-100 text-gray-900' : 'text-gray-700', 'block px-4 py-2 text-sm cursor-pointer']">
                                Export Student Result</p>
                            </MenuItem>
                        </div>
                    </MenuItems>
                </transition>
            </Menu>

            <div class="mb-4 pr-28">
                <h2 class="text-base font-semibold text-gray-900">Student Results</h2>
                <p class="mt-1 text-sm text-gray-500">Filter by student, country, class, year, or exam type.</p>
            </div>

            <div class="clear-both">
                <div class="mb-3 flex items-center justify-between">
                    <h3 class="text-sm font-medium text-gray-700">Filters</h3>
                    <button type="button" @click="resetFilters" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">
                        Reset Filters
                    </button>
                </div>
                <div
                    class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
                    <div class="min-w-0">
                        <label for="student_id" class="block text-sm font-medium text-gray-700 mb-1">Student ID Number</label>
                        <div class="mt-1 rounded-md shadow-sm flex">
                            <input name="student_id" v-model="form.student_id" id="student_id" autocomplete="student_id"
                                placeholder="Enter ID number"
                                class="focus:ring-indigo-500 focus:border-indigo-500 flex-grow block w-full min-w-0 rounded-md sm:text-sm border-gray-300">
                        </div>
                    </div>
                    <div class="min-w-0">
                        <label for="search" class="block text-sm font-medium text-gray-700 mb-1">Search</label>
                        <div class="mt-1 rounded-md shadow-sm flex">
                            <input name="name" v-model="form.search" id="search" autocomplete="search"
                                placeholder="Name, email, or result"
                                class="focus:ring-indigo-500 focus:border-indigo-500 flex-grow block w-full min-w-0 rounded-md sm:text-sm border-gray-300">
                        </div>
                    </div>
                    <div class="min-w-0">
                        <label for="country_id" class="block text-sm font-medium text-gray-700 mb-1">Country</label>
                        <div class="mt-1 rounded-md shadow-sm flex">
                            <select id="country_id" name="country_id" v-model="form.country_id"
                                class="focus:ring-indigo-500 focus:border-indigo-500 flex-grow block w-full min-w-0 rounded-md sm:text-sm border-gray-300">
                                <option value="">All Countries</option>
                                <option v-for="country in countries" :value="country.id" :key="country">
                                    {{ country . name }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="min-w-0">
                        <label for="year" class="block text-sm font-medium text-gray-700 mb-1">Year</label>
                        <div class="mt-1 rounded-md shadow-sm flex">
                            <select id="year" name="year" v-model="form.year"
                                class="focus:ring-indigo-500 focus:border-indigo-500 flex-grow block w-full min-w-0 rounded-md sm:text-sm border-gray-300">
                                <option value="">All Years</option>
                                <option v-for="year in years" :value="year.name" :key="year">
                                    {{ year . name }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="min-w-0">
                        <label for="grade_id" class="block text-sm font-medium text-gray-700 mb-1">Grade</label>
                        <div class="mt-1 rounded-md shadow-sm flex">
                            <select id="grade_id" name="grade_id" v-model="form.grade_id"
                                class="focus:ring-indigo-500 focus:border-indigo-500 flex-grow block w-full min-w-0 rounded-md sm:text-sm border-gray-300">
                                <option value="">All Grades</option>
                                <option v-for="grade in grades" :value="grade.id" :key="grade">
                                    {{ grade . full_name }}</option>
                            </select>
                        </div>
                    </div>
                    <div class="min-w-0">
                        <label for="exam_type" class="block text-sm font-medium text-gray-700 mb-1">Exam Type</label>
                        <div class="mt-1 rounded-md shadow-sm flex">
                            <select id="exam_type" name="exam_type" v-model="form.exam_type"
                                class="focus:ring-indigo-500 focus:border-indigo-500 flex-grow block w-full min-w-0 rounded-md sm:text-sm border-gray-300">
                                <option value="">All Exams</option>
                                <option value="midterm">Midterm</option>
                                <option value="final">Final</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="align-middle min-w-full overflow-x-auto shadow overflow-hidden sm:rounded-lg">

            <!-- student list table -->
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            NO
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            ID Number
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Email Address
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Name
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Father Name
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Grade
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Year
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Total Score
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                            Result
                        </th>

                        <th scope="col" class="relative px-6 py-3">
                            <span class="sr-only">Edit</span>
                        </th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="(score, index) in scores.data" :key="score.id">

                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ index + 1 }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ score.student.id_number || 'not-set' }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                            {{ score.student.email || 'not-set' }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ score . student . fa_name ? score . student . fa_name : score . student . name }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ score . student . fa_father_name ? score . student . fa_father_name : score . student . father_name }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ score . sub_grade . full_name }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ score . year }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ Number(score.total || 0).toFixed(2) }}
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            {{ score . result_name ? score . result_name : score . middle_result_name }}
                        </td>

                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                            <a :href="'/student-result-card/' + score.student.uuid + '/' + score.year + '/'+score.id" target="_blank"
                                class="text-indigo-600 mr-2 hover:text-indigo-900">
                                Result Card</a>

                        </td>
                    </tr>
                </tbody>
            </table>


        </div>
        <no-record-found v-if="scores.data.length == 0"></no-record-found>
        <!-- Pagination -->
        <div v-if="scores.links.length > 3" class="mt-2">
            <div class="flex flex-wrap -mb-1">
                <template v-for="(link, p) in scores.links" :key="p">
                    <div v-if="link.url === null"
                        class="mr-1 mb-1 px-4 py-3 text-sm leading-4 text-gray-400 border rounded"
                        v-html="link.label" />
                    <Link v-else
                        class="mr-1 mb-1 px-4 py-3 text-sm leading-4 border rounded hover:bg-white focus:border-indigo-500 focus:text-indigo-500"
                        :class="{ 'bg-blue-700 text-white': link.active }" :href="link.url"
                        v-html="link.label" />
                </template>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
<script setup>
    import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
    import NoRecordFound from "./../Partials/NoRecordFound.vue";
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
        reactive,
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

    const props = defineProps(['scores', 'errors', 'grades', 'years', 'countries', 'filters']);

    function exportResultCard() {
        axios({
                url: '/get-student-result-as-excel?year='+form.year+'&grade_id='+form.grade_id+'&country_id='+form.country_id,
                method: 'get',
                responseType: 'blob',
            })
            .then(response => {
                const url = window.URL.createObjectURL(new Blob([response.data]));
                const link = document.createElement('a');
                link.href = url;
                link.setAttribute('download', `student-result-from-${form.year}.xlsx`);
                document.body.appendChild(link);
                link.click();
            })
            .catch(error => {
                // Handle the error, e.g., show an error message
            });
    }

    const form = reactive({
        student_id: props.filters?.student_id || '',
        search: props.filters?.search || '',
        year: props.filters?.year || '',
        grade_id: props.filters?.grade_id || '',
        country_id: props.filters?.country_id || '',
        exam_type: props.filters?.exam_type || ''
    });

    function resetFilters() {
        form.student_id = '';
        form.search = '';
        form.year = '';
        form.grade_id = '';
        form.country_id = '';
        form.exam_type = '';
    }

    watch(form, debounce(() => {
        router.get(route('student-result.index'), form, {
            preserveState: true,
            preserveScroll: true,
        });
    }, 300));
</script>
