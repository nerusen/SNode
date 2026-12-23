<x-filament-panels::page class="fi-console-page">
    <div class="fi-console-stack flex min-w-0 flex-col gap-2">
        <x-filament-widgets::widgets
            :columns="$this->getColumns()"
            :data="$this->getWidgetData()"
            :widgets="$this->getVisibleWidgets()"
        />
    </div>

    <x-filament-actions::modals />

</x-filament-panels::page>
