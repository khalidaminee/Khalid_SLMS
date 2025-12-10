<x-jet-form-section submit="updatePassword">
    <x-slot name="title">
        {{ \LaravelLocalization::transRoute('message.update_password') }}
    </x-slot>

    <x-slot name="description">
        {{ \LaravelLocalization::transRoute('message.update_password_message')  }}
    </x-slot>

    <x-slot name="form">
        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="current_password" value="{{ \LaravelLocalization::transRoute('message.current_password')  }}" />
            <x-jet-input id="current_password" type="password" class="mt-1 block w-full" wire:model.defer="state.current_password" autocomplete="current-password" />
            <x-jet-input-error for="current_password" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="password" value="{{ \LaravelLocalization::transRoute('message.new_password')  }}" />
            <x-jet-input id="password" type="password" class="mt-1 block w-full" wire:model.defer="state.password" autocomplete="new-password" />
            <x-jet-input-error for="password" class="mt-2" />
        </div>

        <div class="col-span-6 sm:col-span-4">
            <x-jet-label for="password_confirmation" value="{{ \LaravelLocalization::transRoute('message.confirm_password')  }}" />
            <x-jet-input id="password_confirmation" type="password" class="mt-1 block w-full" wire:model.defer="state.password_confirmation" autocomplete="new-password" />
            <x-jet-input-error for="password_confirmation" class="mt-2" />
        </div>
    </x-slot>

    <x-slot name="actions">
        <x-jet-action-message class="mr-3" on="saved">
            {{ \LaravelLocalization::transRoute('message.saved')  }}
        </x-jet-action-message>

        <x-jet-button>
            {{ \LaravelLocalization::transRoute('message.save')  }}
        </x-jet-button>
    </x-slot>
</x-jet-form-section>
