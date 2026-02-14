@extends('adminlayout.main')



    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Create Estate') }}
        </h2>
    </x-slot>

@section('content')
<div class="col-sm-6">
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="max-w-7xl max-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="mb-0">Add Estate</h3>
                        <hr/>
                       


 <form method="POST" action="{{route('estates.store')}}">
        @csrf
        @method('post')

        <!-- Estate Name -->
         <div class="mt-4">
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Estate, area covered -->
           <div class="mt-4">
            <x-input-label for="area" :value="__('Area')" />
            <x-text-input id="area" class="block mt-1 w-full" type="text" name="area" :value="old('area')" required autofocus autocomplete="area" />
            <x-input-error :messages="$errors->get('area')" class="mt-2" />
        </div>

        <!-- Estate Location -->
               <div class="mt-4">
            <x-input-label for="location" :value="__('Location')" />
            <x-text-input id="location" class="block mt-1 w-full" type="text" name="location" :value="old('location')" required autofocus autocomplete="location" />
            <x-input-error :messages="$errors->get('location')" class="mt-2" />
        </div>

        <!-- Date Launched -->
            <div class="mt-4">
            <x-input-label for="date" :value="__('Date')" />
            <x-text-input id="date_launched" class="block mt-1 w-full" type="date" name="date_launched" :value="old('date_launched')" required autofocus autocomplete="date_launched" />
            <x-input-error :messages="$errors->get('date_launched')" class="mt-2" />
        </div>

       
          <!-- Estate Description -->
               <div class="mt-4">
            <x-input-label for="description" :value="__('Description')" />
            <x-text-input id="description" class="block mt-1 w-full" type="text" name="description" :value="old('description')" required autofocus autocomplete="description" />
            <x-input-error :messages="$errors->get('description')" class="mt-2" />
        </div>

         <!-- Admin email-->
        <div class="mt-4">
            <x-input-label for="adminemail" :value="__('Admin Email')" />
            <x-text-input id="adminemail" class="block mt-1 w-full" type="email" name="adminemail" :value="old('adminemail')" required autocomplete="adminemail" />
            <x-input-error :messages="$errors->get('adminemail')" class="mt-2" />
        </div>

        <!-- User email-->
        <div class="mt-4">
            <x-input-label for="useremail" :value="__('User Email')" />
            <x-text-input id="useremail" class="block mt-1 w-full" type="email" name="useremail" :value="old('useremail')" required autocomplete="useremail" />
            <x-input-error :messages="$errors->get('useremail')" class="mt-2" />
        </div>

           <div class="flex items-center justify-end mt-4">
            <x-primary-button class="ms-4">
                {{ __('Create') }}
            </x-primary-button>
        </div>
       
    </form>

                </div>

            </div>
        </div>
    </div>

@endsection