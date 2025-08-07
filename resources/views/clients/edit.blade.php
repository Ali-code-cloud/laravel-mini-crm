<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Client') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-hidden shadow sm:rounded-lg p-6 bg-white border-b      border-gray-200">
                    <form method="POST" action="{{ route('clients.update', $client) }}">
                        @method('PUT')
                        @csrf
                        <div class="mt-2">
                            <b>Contact Information</b>
                        </div>
                        <!-- First Name -->
                        <div class="mt-2">
                            <x-input-label for="contact_name" :value="__('Name')" />
                            <x-text-input id="contact_name" class="block mt-1 w-full" type="text" name="contact_name"
                                :value="old('contact_name')"  autocomplete="contact_name" />
                            <x-input-error :messages="$errors->get('contact_name')" class="mt-2" />
                        </div>
                        {{-- <div>
                            @error('first_name')
                                <div class="alert alert-danger">{{ $message }}</div>
                            @enderror
                        </div> --}}

                        <!-- Email Address -->
                        <div class="mt-4">
                            <x-input-label for="contact_email" :value="__('Email')" />
                            <x-text-input id="contact_email" class="block mt-1 w-full" type="email" name="contact_email"
                                :value="old('contact_email')" autocomplete="contact_email" />
                            <x-input-error :messages="$errors->get('contact_email')" class="mt-2" />
                        </div>

                        <!-- contact_phone_number -->
                        <div class="mt-4">
                            <x-input-label for="contact_phone_number" :value="__('Phone')" />
                            <x-text-input id="contact_phone_number" class="block mt-1 w-full" type="text" name="contact_phone_number"
                                :value="old('contact_phone_number')" autocomplete="contact_phone_number" />
                            <x-input-error :messages="$errors->get('contact_phone_number')" class="mt-2" />
                        </div>
                        <div class="mt-2">
                            <b>Company Information</b>
                        <!-- company_name -->
                        <div class="mt-2">
                            <x-input-label for="company_name" :value="__('Company Name')" />
                            <x-text-input id="company_name" class="block mt-1 w-full" type="text" name="company_name"
                                :value="old('company_name')" autocomplete="company_name" />
                            <x-input-error :messages="$errors->get('company_name')" class="mt-2" />
                        </div>

                        <!-- company_address -->
                        <div class="mt-4">
                            <x-input-label for="company_address" :value="__('Company Address')" />
                            <x-text-input id="company_name" class="block mt-1 w-full" type="text" name="company_address"
                                :value="old('company_address')" autocomplete="company_address" />
                            <x-input-error :messages="$errors->get('company_address')" class="mt-2" />
                        </div>

                        <!-- company_city -->
                        <div class="mt-4">
                            <x-input-label for="company_city" :value="__('Company City')" />
                            <x-text-input id="company_city" class="block mt-1 w-full" type="text" name="company_city"
                                :value="old('company_city')" autocomplete="company_city" />
                            <x-input-error :messages="$errors->get('company_city')" class="mt-2" />
                        </div>

                        <!-- company_zip -->
                        <div class="mt-4">
                            <x-input-label for="company_zip" :value="__('Zip')" />
                            <x-text-input id="company_zip" class="block mt-1 w-full" type="text" name="company_zip"
                                :value="old('company_zip')" autocomplete="company_zip" />
                            <x-input-error :messages="$errors->get('company_zip')" class="mt-2" />
                        </div>

                        {{-- company_vat --}}
                        <div class="mt-4">
                            <x-input-label for="company_vat" :value="__('Company VAT')" />
                            <x-text-input id="company_vat" class="block mt-1 w-full" type="text" name="company_vat"
                                :value="old('company_vat')" autocomplete="company_vat" />
                            <x-input-error :messages="$errors->get('company_vat')" class="mt-2" />
                        </div>

                        <!-- Submit Button -->

                        <div class="flex items-center justify-end mt-4">

                            <x-primary-button class="ms-4">
                                {{ __('Save') }}
                            </x-primary-button>
                        </div>
                    </form>


                </div>

            </div>
        </div>
    </div>
</x-app-layout>