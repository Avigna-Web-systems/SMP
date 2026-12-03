<?php

use Livewire\Component;
use App\Models\studentdata;
use Livewire\Attributes\Validate;

new class extends Component {
    //

    #[Validate('required',message:'Sur Name must')]
    public $surname;

    #[Validate('required',message:'Full Name must')]
    public $fullname;

    #[Validate('required',message:'Father Name must')]
    public $fathername;

    #[Validate('required',message:'Mother Name must')]    
    public $mothername;

    #[Validate('required',message:'Date of Birth must')]
    public $dob;

    #[Validate('required',message:'Email must')]
    public $email;

    #[Validate('required',message:'Mobile must')]
    public $mobile;

    #[Validate('required',message:'Gender must')]
    public $gender;

    #[Validate('required',message:'Class must')]
    public $class;

    #[Validate('required',message:'Address must')]
    public $address;

    public $studentdata;

    public function savedata()
    {
        $this->validate();
        $studentdata = new studentdata();
        
        $studentdata->surname = $this->surname;
        $studentdata->fullname = $this->fullname;
        $studentdata->fathername = $this->fathername;
        $studentdata->mothername = $this->mothername;
        $studentdata->dob = $this->dob;
        $studentdata->email = $this->email;
        $studentdata->mobile = $this->mobile;
        $studentdata->gender = $this->gender;
        $studentdata->class = $this->class;
        $studentdata->address = $this->address;

        $studentdata->save();
        $this->reset();

        return back()->with('success', 'student data saved succefully');
    }
};
?>

<div wire:poll>
    {{-- Simplicity is the ultimate sophistication. - Leonardo da Vinci --}}

    <div class="ml-[500px] w-[800px] h-[900px] mt-[20px] rounded-2xl bg-sky-300">


        {{-- <div class="ml-[20px]"> --}}

        <div class="text-center pt-[20px] text-[25px] text-gray-600 underline">Student Information</div>


         
        <div class="ml-[130px]">
            <img src="{{ asset('images/student1.jpeg') }}" alt="" class="w-[150px] h-[150px] bg-white">
            <br>
            <input type="file" name="" id="" class="bg-white text-center w-auto py-[px] rounded-[8px]">
        </div>
        {{-- </div> --}}



        <form wire:submit="savedata">



            <div class="ml-[20px] mt-[50px] w-auto">

                 @if (session('success'))
                <div class="alert alert-success text-green-600 text-center">
                    {{ session('success') }}
                </div>
                <br> 
            @endif

                <input wire:model="surname" type="text" name="" id="" autofocus
                    placeholder="Student Sur-Name" class="h-[35px] w-[500px] px-2 bg-white ml-[100px] rounded-[8px]">
                    <span>@error('surname')
                         <span class="text-red-500 text-sm underline">{{ $message }}</span>
                    @enderror</span>
                <br>
                <br>
                <input wire:model="fullname" type="text" name="" id=""
                    placeholder="Student Full-Name" class="h-[35px] w-[500px] px-2 bg-white ml-[100px] rounded-[8px]">
                     <span>@error('fullname')
                         <span class="text-red-500 text-sm underline">{{ $message }}</span>
                    @enderror</span>
                <br>
                <br>
                <input wire:model="fathername" type="text" name="" id=""
                    placeholder="Student Father-Name" class="h-[35px] w-[500px] px-2 bg-white ml-[100px] rounded-[8px]">
                     <span>@error('fathername')
                         <span class="text-red-500 text-sm underline">{{ $message }}</span>
                    @enderror</span>
                <br>
                <br>
                <input wire:model="mothername" type="text" name="" id=""
                    placeholder="Student Mother-Name" class="h-[35px] w-[500px] px-2 bg-white ml-[100px] rounded-[8px]">
                     <span>@error('mothername')
                         <span class="text-red-500 text-sm underline">{{ $message }}</span>
                    @enderror</span>
                <br>
                <br>
                <label for="" class="ml-[100px] rounded-[8px]">DOB:</label>
                <input wire:model="dob" type="date" name="" id=""
                    class="h-[35px] w-[460px] px-2 bg-white ml-[] rounded-[8px]">
                     <span>@error('dob')
                         <span class="text-red-500 text-sm underline">{{ $message }}</span>
                    @enderror</span>
                <br>
                <br>
                <input wire:model="email" type="email" name="" id=""
                    placeholder="Sample Email: example@example.com"
                    class="h-[35px] w-[500px] px-2 bg-white ml-[100px] rounded-[8px]">
                     <span>@error('email')
                         <span class="text-red-500 text-sm underline">{{ $message }}</span>
                    @enderror</span>
                <br>
                <br>

                <input wire:model="mobile" type="text" name="" id=""
                    placeholder="Mobile No: 7589632145"
                    class="h-[35px] w-[500px] px-2 bg-white ml-[100px] rounded-[8px]">
                     <span>@error('mobile')
                         <span class="text-red-500 text-sm underline">{{ $message }}</span>
                    @enderror</span>
                <br>
                <br>
                <label for="" class="ml-[100px] rounded-[8px]">Gender:</label>
                <input wire:model="gender" type="radio" name="gender" id="" value="male"
                    class="  bg-white ml-[10px] rounded-[8px]"> Male
                     

                <input wire:model="gender" type="radio" name="gender" id="" value="female"
                    class="  bg-white ml-[100px] rounded-[8px]"> Female

                <input wire:model="gender" type="radio" name="gender" id="" value="other"
                    class="  bg-white ml-[100px] rounded-[8px]"> Other

                    <span>@error('gender')
                         <span class="text-red-500 text-sm underline">{{ $message }}</span>
                    @enderror</span>

                <br> <br>
                {{-- <label for="" class="ml-[100px] rounded-[8px]">Class:</label> --}}
                <select wire:model="class" name="" id=""
                    class="h-[35px] w-[500px] px-2 bg-white ml-[100px] rounded-[8px]">
                    <option value="" hidden>Select Class</option>
                    <option value="1">Class-1</option>
                    <option value="2">Class-2</option>
                    <option value="3">Class-3</option>
                    <option value="4">Class-4</option>
                    <option value="5">Class-5</option>
                    <option value="6">Class-6</option>
                    <option value="7">Class-7</option>
                    <option value="8">Class-8</option>
                    <option value="9">Class-9</option>
                    <option value="10">Class-10</option>
                </select>
                <span>@error('class')
                         <span class="text-red-500 text-sm underline">{{ $message }}</span>
                    @enderror</span>
                <br>
                <br>
                <textarea wire:model="address" name="" placeholder='Student Address Here' id=""
                    class="h-[100px] w-[500px] resize-none px-2 bg-white ml-[100px] rounded-[8px] "></textarea>
                    <span>@error('address')
                         <span class="text-red-500 text-sm underline">{{ $message }}</span>
                    @enderror</span>
                <br>
                <br>
                <button type="submit"
                    class="h-[35px] w-[500px] px-2 bg-blue-500 ml-[100px] rounded-[8px] hover:cursor-pointer hover:text-white">Save
                    Student Information</button>







            </div>

        </form>

    </div>


</div>
