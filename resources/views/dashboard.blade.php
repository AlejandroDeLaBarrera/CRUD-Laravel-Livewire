<x-layouts::app :title="__('Dashboard')">
    <div class="flex h-full w-full flex-1 flex-col gap-6 rounded-xl p-6">

        <div
            class="rounded-xl border border-neutral-200 bg-white p-8 shadow-sm dark:border-neutral-700 dark:bg-neutral-800">
            <h1 class="mb-4 text-3xl font-bold text-neutral-900 dark:text-white">
                Gestión de Productos
            </h1>

            <p class="mb-4 text-neutral-600 dark:text-neutral-300">
                Bienvenido al sistema de gestión de productos desarrollado con
                Laravel 13 y Livewire. Esta aplicación permite administrar de forma
                sencilla el catálogo de productos mediante operaciones CRUD
                (Crear, Leer, Actualizar y Eliminar).
            </p>

            <h2 class="mb-2 text-xl font-semibold text-neutral-900 dark:text-white">
                Funcionalidades disponibles
            </h2>

            <ul class="list-disc space-y-2 pl-6 text-neutral-600 dark:text-neutral-300">
                <li>Visualización del listado completo de productos.</li>
                <li>Creación de nuevos productos.</li>
                <li>Edición de la información existente.</li>
                <li>Eliminación de productos.</li>
                <li>Interfaz dinámica utilizando Livewire.</li>
                <li>Diseño responsive con Tailwind CSS.</li>
                <li>Validación de datos.</li>
            </ul>

            <div class="mt-6 rounded-lg bg-blue-50 p-4 text-blue-800 dark:bg-blue-900/20 dark:text-blue-300">
                Utiliza la opción <strong>Products</strong> del menú lateral para comenzar a gestionar el catálogo.
            </div>
        </div>
    </div>
</x-layouts::app>
