<script setup>
import { computed, onMounted, onUnmounted, ref, nextTick, watch } from 'vue';
import { Link, usePage } from '@inertiajs/vue3';

const props = defineProps({
    item: Object, // The dynamic item (e.g., brand, product, order, etc.)
    actions: Array, // List of actions for the dropdown
    align: {
        type: String,
        default: 'right',
    },
    width: {
        type: String,
        default: '48',
    },
    contentClasses: {
        type: String,
        default: 'py-1 bg-white',
    },
});

const closeOnEscape = (e) => {
    if (open.value && e.key === 'Escape') {
        open.value = false;
    }
};

onMounted(() => document.addEventListener('keydown', closeOnEscape));
onUnmounted(() => document.removeEventListener('keydown', closeOnEscape));

const widthClass = computed(() => {
    return {
        48: 'w-48',
    }[props.width.toString()];
});

const alignmentClasses = computed(() => {
    if (props.align === 'left') {
        return 'ltr:origin-top-left rtl:origin-top-right start-0';
    } else if (props.align === 'right') {
        return 'ltr:origin-top-right rtl:origin-top-left end-0';
    } else {
        return 'origin-top';
    }
});

const open = ref(false);

</script>

<template>
    <div class="relative">
        <div @click="open = !open">
            <button
                ref="dropdownTrigger"
                class="btn btn-sm btn-light btn-flex btn-center btn-active-light-primary">
                Actions
                <i class="ki-duotone ki-down fs-5 ms-1"></i>
            </button>
        </div>

        <Transition
            enter-active-class="transition ease-out duration-200"
            enter-from-class="opacity-0 scale-95"
            enter-to-class="opacity-100 scale-100"
            leave-active-class="transition ease-in duration-75"
            leave-from-class="opacity-100 scale-100"
            leave-to-class="opacity-0 scale-95"
        >
            <div
                v-show="open"
                class="absolute z-50 rounded-md"
                :class="[widthClass, alignmentClasses]"
                style="display: none"
                @click="open = false"
            >
                <div
                    class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4 show rounded-md ring-1 ring-black ring-opacity-5"
                    :class="contentClasses"
                >
                    <!-- Dynamic Menu Items -->
                    <div v-for="(action, index) in actions" :key="index" class="menu-item px-3">
                        <Link v-if="action.type === 'link'" :href="route(action.route, item.id)" class="menu-link px-3">
                            {{ action.label }}
                        </Link>

                        <!-- Render Buttons -->
                        <button
                            v-else-if="action.type === 'button'"
                            class="menu-link px-3 w-100"
                            v-bind:data-kt-action="action.label === 'Delete' ? 'delete_row' : null"
                            @click="action.handler ? action.handler(item) : null">
                            {{ action.label }}
                        </button>
                    </div>
                </div>
            </div>
        </Transition>
    </div>
</template>
