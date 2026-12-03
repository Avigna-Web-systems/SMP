<?php

use Livewire\Component;
use Livewire\Attributes\Validate;
use App\Models\studentdata; // Make sure this matches your exact Model namespace

new class extends Component {

    #[Validate('required', message: 'Sur Name must')]
    public $surname;

    #[Validate('required', message: 'Full Name must')]
    public $fullname;

    #[Validate('required', message: 'Father Name must')]
    public $fathername;

    #[Validate('required', message: 'Mother Name must')]    
    public $mothername;

    #[Validate('required', message: 'Date of Birth must')]
    public $dob;

    #[Validate('required', message: 'Email must')]
    public $email;

    #[Validate('required', message: 'Mobile must')]
    public $mobile;

    #[Validate('required', message: 'Gender must')]
    public $gender;

    #[Validate('required', message: 'Class must')]
    public $class;

    #[Validate('required', message: 'Address must')]
    public $address;

    public $student; 

  
    public function mount($id)
    {
        $this->student = studentdata::find($id);

        // Pre-fill the form inputs with existing database values
        $this->surname = $this->student->surname;
        $this->fullname = $this->student->fullname;
        $this->fathername = $this->student->fathername;
        $this->mothername = $this->student->mothername;
        $this->dob = $this->student->dob;
        $this->email = $this->student->email;
        $this->mobile = $this->student->mobile;
        $this->gender = $this->student->gender;
        $this->class = $this->student->class;
        $this->address = $this->student->address;
    }

   
    public function savechanges()
    {
        $this->validate();

        $this->student->surname = $this->surname;
        $this->student->fullname = $this->fullname;
        $this->student->fathername = $this->fathername;
        $this->student->mothername = $this->mothername;
        $this->student->dob = $this->dob;
        $this->student->email = $this->email;
        $this->student->mobile = $this->mobile;
        $this->student->gender = $this->gender;
        $this->student->class = $this->class;
        $this->student->address = $this->address;

        $this->student->save();

        session()->flash('success', 'Student data updated successfully!');
         return $this->redirect('/', navigate: true);
    }
    public function cacel()
    {
        return $this->reset();
    }
    public function BackToList()
    {
        return $this->redirect(route('student.list'), navigate: true);
    }
};
?>

<div>
    <div class="ml-[500px] w-[800px] h-[900px] mt-[20px] rounded-2xl bg-sky-300">

        <div class="text-center pt-[20px] text-[25px] text-gray-600 underline">
            Edit Student Information
        </div>

        <form wire:submit="savechanges" class="mt-[50px]">

            <div class="ml-[20px] mt-[50px] w-auto">

                @if (session('success'))
                    <div class="alert alert-success text-green-700 font-bold text-center">
                        {{ session('success') }}
                    </div>
                    <br> 
                @endif

                <input wire:model="surname" type="text" autofocus
                    placeholder="Student Sur-Name" class="h-[35px] w-[500px] px-2 bg-white ml-[100px] rounded-[8px]">
                <span>@error('surname')
                    <span class="text-red-500 text-sm underline">{{ $message }}</span>
                @enderror</span>
                <br><br>

                <input wire:model="fullname" type="text"
                    placeholder="Student Full-Name" class="h-[35px] w-[500px] px-2 bg-white ml-[100px] rounded-[8px]">
                <span>@error('fullname')
                    <span class="text-red-500 text-sm underline">{{ $message }}</span>
                @enderror</span>
                <br><br>

                <input wire:model="fathername" type="text"
                    placeholder="Student Father-Name" class="h-[35px] w-[500px] px-2 bg-white ml-[100px] rounded-[8px]">
                <span>@error('fathername')
                    <span class="text-red-500 text-sm underline">{{ $message }}</span>
                @enderror</span>
                <br><br>

                <input wire:model="mothername" type="text"
                    placeholder="Student Mother-Name" class="h-[35px] w-[500px] px-2 bg-white ml-[100px] rounded-[8px]">
                <span>@error('mothername')
                    <span class="text-red-500 text-sm underline">{{ $message }}</span>
                @enderror</span>
                <br><br>

                <label class="ml-[100px] rounded-[8px]">DOB:</label>
                <input wire:model="dob" type="date"
                    class="h-[35px] w-[460px] px-2 bg-white rounded-[8px]">
                <span>@error('dob')
                    <span class="text-red-500 text-sm underline">{{ $message }}</span>
                @enderror</span>
                <br><br>

                <input wire:model="email" type="email"
                    placeholder="Sample Email: example@example.com"
                    class="h-[35px] w-[500px] px-2 bg-white ml-[100px] rounded-[8px]">
                <span>@error('email')
                    <span class="text-red-500 text-sm underline">{{ $message }}</span>
                @enderror</span>
                <br><br>

                <input wire:model="mobile" type="text"
                    placeholder="Mobile No: 7589632145"
                    class="h-[35px] w-[500px] px-2 bg-white ml-[100px] rounded-[8px]">
                <span>@error('mobile')
                    <span class="text-red-500 text-sm underline">{{ $message }}</span>
                @enderror</span>
                <br><br>

                <label class="ml-[100px] rounded-[8px]">Gender:</label>
                <input wire:model="gender" type="radio" name="gender" value="male"
                    class="bg-white ml-[10px] rounded-[8px]"> Male

                <input wire:model="gender" type="radio" name="gender" value="female"
                    class="bg-white ml-[100px] rounded-[8px]"> Female

                <input wire:model="gender" type="radio" name="gender" value="other"
                    class="bg-white ml-[100px] rounded-[8px]"> Other

                <span>@error('gender')
                    <span class="text-red-500 text-sm underline">{{ $message }}</span>
                @enderror</span>
                <br><br>

                <select wire:model="class"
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
                <br><br>

                <textarea wire:model="address" placeholder="Student Address Here"
                    class="h-[100px] w-[500px] resize-none px-2 bg-white ml-[100px] rounded-[8px]"></textarea>
                <span>@error('address')
                    <span class="text-red-500 text-sm underline">{{ $message }}</span>
                @enderror</span>
                <br><br>
                    
<div class="flex gap-4 ml-[100px] w-[500px]">
    <button type="submit"
        class="h-[35px] flex-1 px-2 bg-green-600 text-white rounded-[8px] hover:cursor-pointer hover:bg-green-700">
        Update Student Information
    </button>

    <button type="button" wire:click="cacel"
        class="h-[35px] px-5 bg-gray-500 text-white rounded-[8px] flex items-center justify-center hover:bg-gray-600">
        Cancel
    </button>
    
</div>
<button type="button" wire:click="BackToList"
        class="h-[35px] px-5 bg-blue-500 text-white rounded-[8px] flex items-center justify-center hover:bg-gray-600 mt-[10px] ml-[100px]">
        Back to List
    </button>
 {{-- <a href="{{ route('student.list') }}" class="ml-[100px] mt-[20px] inline-block text-blue-600 hover:underline">Back to Student List</a> --}}

            </div>
        </form>
    </div>
</div>
