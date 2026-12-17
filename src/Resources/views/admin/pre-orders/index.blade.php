<x-admin::layouts>
    <!-- Page Title -->
    <x-slot:title>
        @lang('pre_order::app.admin.pre-orders.title')
    </x-slot>

    @php
        /**
         * The desktop grid packs the columns into three groups, the way the catalog product
         * grid does, instead of giving each of the eleven columns its own scrolling column.
         * Both the header and the rows are driven by this one definition.
         */
        $columnGroups = [
            ['product_name', 'customer_name', 'customer_email'],
            ['base_paid_amount', 'base_remaining_amount', 'preorder_type', 'id', 'created_at'],
            ['status', 'email_sent', 'order_id', 'payment_order_id'],
        ];

        /**
         * Rendered as the bare value; everything else is prefixed with its column label.
         */
        $unlabelledColumns = ['product_name', 'status'];

        /**
         * Emitted with single quotes so the arrays survive inside the double-quoted Vue
         * attributes; @json() would close the attribute on its first double quote.
         */
        $columnGroupsJs = str_replace('"', "'", json_encode($columnGroups));

        $unlabelledColumnsJs = str_replace('"', "'", json_encode($unlabelledColumns));
    @endphp

    <div class="flex items-center justify-between gap-3 max-sm:flex-wrap">
        <p class="text-xl font-bold text-gray-800 dark:text-white">
            @lang('pre_order::app.admin.pre-orders.title')
        </p>

        <div class="flex items-center gap-x-1.5">
            <!-- Export Modal -->
            <x-admin::datagrid.export src="{{ route('admin.pre_order.pre_orders.index') }}" />
        </div>
    </div>

    {!! view_render_event('bagisto.admin.pre_order.list.before') !!}

    <x-admin::datagrid :src="route('admin.pre_order.pre_orders.index')">
        <!-- Datagrid Header -->
        <template #header="{
            isLoading,
            available,
            applied,
            selectAll,
            sort
        }">
            <template v-if="isLoading">
                <x-admin::shimmer.datagrid.table.head
                    :isMultiRow="true"
                    template="minmax(0, 2fr) minmax(0, 1fr) minmax(0, 1fr)"
                    :groups="[3, 4, 4]"
                />
            </template>

            <template v-else>
                <!--
                    The grouped header belongs to the desktop layout. On mobile every record
                    is a labelled card, so the header collapses to the select-all control the
                    cards' checkboxes belong to.
                -->
                <div
                    class="row mb-4 flex items-center gap-2.5 border-b px-4 py-4 dark:border-gray-800 md:hidden"
                    v-if="available.massActions.length"
                >
                    <label
                        class="flex w-max cursor-pointer select-none items-center gap-1"
                        for="mass_action_select_all_records_mobile"
                    >
                        <input
                            type="checkbox"
                            name="mass_action_select_all_records_mobile"
                            id="mass_action_select_all_records_mobile"
                            class="peer hidden"
                            :checked="['all', 'partial'].includes(applied.massActions.meta.mode)"
                            @change="selectAll"
                        >

                        <span
                            class="icon-uncheckbox cursor-pointer rounded-md text-2xl"
                            :class="[
                                applied.massActions.meta.mode === 'all' ? 'peer-checked:icon-checked peer-checked:text-blue-600' : (
                                    applied.massActions.meta.mode === 'partial' ? 'peer-checked:icon-checkbox-partial peer-checked:text-blue-600' : ''
                                ),
                            ]"
                        >
                        </span>
                    </label>
                </div>

                <div class="row datagrid-head datagrid-head-cards grid grid-cols-[2fr_1fr_1fr] grid-rows-1 max-md:hidden">
                    <div
                        class="flex select-none items-center gap-2.5"
                        v-for="(columnGroup, index) in {!! $columnGroupsJs !!}"
                    >
                        <label
                            class="flex w-max cursor-pointer select-none items-center gap-1"
                            for="mass_action_select_all_records"
                            v-if="! index && available.massActions.length"
                        >
                            <input
                                type="checkbox"
                                name="mass_action_select_all_records"
                                id="mass_action_select_all_records"
                                class="peer hidden"
                                :checked="['all', 'partial'].includes(applied.massActions.meta.mode)"
                                @change="selectAll"
                            >

                            <span
                                class="icon-uncheckbox cursor-pointer rounded-md text-2xl"
                                :class="[
                                    applied.massActions.meta.mode === 'all' ? 'peer-checked:icon-checked peer-checked:text-blue-600' : (
                                        applied.massActions.meta.mode === 'partial' ? 'peer-checked:icon-checkbox-partial peer-checked:text-blue-600' : ''
                                    ),
                                ]"
                            >
                            </span>
                        </label>

                        <p class="text-gray-600 dark:text-gray-300">
                            <span class="[&>*]:after:content-['_/_']">
                                <template v-for="column in columnGroup">
                                    <span
                                        class="after:content-['/'] last:after:content-['']"
                                        :class="{
                                            'font-medium text-gray-800 dark:text-white': applied.sort.column == column,
                                            'cursor-pointer hover:text-gray-800 dark:hover:text-white': available.columns.find(columnTemp => columnTemp.index === column)?.sortable,
                                        }"
                                        @click="
                                            available.columns.find(columnTemp => columnTemp.index === column)?.sortable ? sort(available.columns.find(columnTemp => columnTemp.index === column)): {}
                                        "
                                    >
                                        @{{ available.columns.find(columnTemp => columnTemp.index === column)?.label }}
                                    </span>
                                </template>
                            </span>

                            <i
                                class="align-text-bottom text-base text-gray-800 dark:text-white ltr:ml-1.5 rtl:mr-1.5"
                                :class="[applied.sort.order === 'asc' ? 'icon-down-stat': 'icon-up-stat']"
                                v-if="columnGroup.includes(applied.sort.column)"
                            ></i>
                        </p>
                    </div>
                </div>
            </template>
        </template>

        <!-- Datagrid Body -->
        <template #body="{
            isLoading,
            available,
            applied
        }">
            <template v-if="isLoading">
                <x-admin::shimmer.datagrid.table.body
                    :isMultiRow="true"
                    template="minmax(0, 2fr) minmax(0, 1fr) minmax(0, 1fr)"
                    :groups="[3, 4, 4]"
                    :mobileLines="9"
                />
            </template>

            <template v-else>
                <template v-if="available.records.length">
                    <div
                        class="row border-b px-4 py-4 text-gray-600 transition-all hover:bg-gray-50 dark:border-gray-800 dark:text-gray-300 dark:hover:bg-gray-950 md:grid md:grid-cols-[2fr_1fr_1fr] md:grid-rows-1 md:gap-1.5"
                        v-for="record in available.records"
                    >
                        <!-- Mobile Card -->
                        <div class="grid gap-3 md:hidden">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-start gap-2.5">
                                    <label
                                        :for="`mass_action_select_record_mobile_${record[available.meta.primary_column]}`"
                                        v-if="available.massActions.length"
                                    >
                                        <input
                                            type="checkbox"
                                            :name="`mass_action_select_record_mobile_${record[available.meta.primary_column]}`"
                                            :value="record[available.meta.primary_column]"
                                            :id="`mass_action_select_record_mobile_${record[available.meta.primary_column]}`"
                                            class="peer hidden"
                                            v-model="applied.massActions.indices"
                                        >

                                        <span class="icon-uncheckbox peer-checked:icon-checked cursor-pointer rounded-md text-2xl peer-checked:text-blue-600">
                                        </span>
                                    </label>

                                    <p class="break-all text-base font-semibold text-gray-800 dark:text-white">
                                        @{{ record.product_name }}
                                    </p>
                                </div>

                                <p
                                    class="shrink-0"
                                    v-html="record.status"
                                ></p>
                            </div>

                            <!--
                                Driven by the grid's own column definitions so the card picks
                                up column changes, translations and closures for free.
                            -->
                            <template v-for="column in available.columns">
                                <div
                                    class="flex items-start justify-between gap-3 text-sm"
                                    v-if="column.visibility && ! {!! $unlabelledColumnsJs !!}.includes(column.index)"
                                >
                                    <span class="shrink-0 text-gray-500 dark:text-gray-400">
                                        @{{ column.label }}
                                    </span>

                                    <span
                                        class="break-all text-right text-gray-800 dark:text-white"
                                        v-html="record[column.index]"
                                    ></span>
                                </div>
                            </template>
                        </div>

                        <div class="hidden md:contents">
                            <template v-for="(columnGroup, index) in {!! $columnGroupsJs !!}">
                                <div class="flex gap-2.5">
                                    <label
                                        :for="`mass_action_select_record_${record[available.meta.primary_column]}`"
                                        v-if="! index && available.massActions.length"
                                    >
                                        <input
                                            type="checkbox"
                                            :name="`mass_action_select_record_${record[available.meta.primary_column]}`"
                                            :value="record[available.meta.primary_column]"
                                            :id="`mass_action_select_record_${record[available.meta.primary_column]}`"
                                            class="peer hidden"
                                            v-model="applied.massActions.indices"
                                        >

                                        <span class="icon-uncheckbox peer-checked:icon-checked cursor-pointer rounded-md text-2xl peer-checked:text-blue-600">
                                        </span>
                                    </label>

                                    <div class="flex flex-col gap-1.5">
                                        <template v-for="column in columnGroup">
                                            <p
                                                class="break-all text-base font-semibold text-gray-800 dark:text-white"
                                                v-if="column === 'product_name'"
                                            >
                                                @{{ record.product_name }}
                                            </p>

                                            <p
                                                v-else-if="column === 'status'"
                                                v-html="record.status"
                                            ></p>

                                            <p
                                                class="flex flex-wrap items-center gap-1 break-all text-gray-600 dark:text-gray-300"
                                                v-else
                                            >
                                                <span>
                                                    @{{ available.columns.find(columnTemp => columnTemp.index === column)?.label }} -
                                                </span>

                                                <span v-html="record[column]"></span>
                                            </p>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </template>

                <template v-else>
                    <div class="row grid min-h-65 place-content-center justify-items-center gap-3 border-b px-4 py-8 text-center text-gray-600 dark:border-gray-800 dark:text-gray-300">
                        <img
                            class="h-30 w-30 select-none p-2 dark:mix-blend-exclusion dark:invert"
                            src="{{ bagisto_asset('images/empty-placeholders/default.svg') }}"
                            alt=""
                            aria-hidden="true"
                        />

                        <p class="text-base font-semibold text-gray-500 dark:text-gray-300">
                            @lang('pre_order::app.admin.pre-orders.no-records-available')
                        </p>

                        <p class="max-w-sm text-sm text-gray-400 dark:text-gray-400">
                            @lang('pre_order::app.admin.pre-orders.no-records-hint')
                        </p>
                    </div>
                </template>
            </template>
        </template>
    </x-admin::datagrid>

    {!! view_render_event('bagisto.admin.pre_order.list.after') !!}
</x-admin::layouts>
