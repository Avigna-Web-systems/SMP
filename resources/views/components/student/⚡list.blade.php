<?php

use Livewire\Component;
use App\Models\studentdata;

new class extends Component {
    //

    public $studentdb;

    public function mount()
    {
        $this->studentdb = studentdata::all();
    }
};
?>

<div>
    {{-- Live as if you were to die tomorrow. Learn as if you were to live forever. - Mahatma Gandhi --}}

    <div class="text-center mt-[70px] text-2xl text-blue-600   text-5xl">Student Records</div>

     @if (session('success'))
    <div class="p-3 mb-4 text-green-800 bg-green-100 border border-green-400 rounded-lg text-center">
        {{ session('success') }}
    </div>
@endif

<div class="mt-[50px] ml-[50px]  bg-blue-400 w-[1600px] h-auto mb-[200px]">
        <table class="border-2 ml-[10px] mt-[-20px] text-[20px] w-auto h-auto">
            <thead>
                <tr  class="border-2 text-white text-center  ">
                    <th class="border-2 w-[100px]">ID</th>
                    <th class="border-2 w-[200px]"> Sur Name</th> &nbsp;
                    <th class=" border-2   w-[100px]"> Name</th> &nbsp;
                    <th class=" border-2  w-[200px]"> Father Name</th> &nbsp;
                    <th class=" border-2  w-[200px]"> Mother Name</th> &nbsp;
                    <th class=" border-2  w-[100px]"> DOB</th> &nbsp;
                    <th class= " border-2  w-[100px]"> Email</th> &nbsp;
                    <th class=" border-2  w-[100px]"> Mobile</th> &nbsp;
                    <th class=" border-2 w-[100px]"> Gender</th> &nbsp;
                    <th class=" border-2  w-[100px]"> Class</th> &nbsp;
                    <th class=" border-2 w-[100px]"> Address</th> &nbsp;
                    <th class=" border-2  w-[200px]">Action</th>
                </tr>
                <br>
            </thead>


            <tbody>

                @foreach ($studentdb as $studentinfo)
                 
                    <tr class="border-2    text-white w-auto">
                        <td class="border-2  " wire:key={{ $studentinfo->id }}>{{ $studentinfo->id }}</td>                        
                        <td class="border-2  ">{{ $studentinfo->surname }}</td>
                        <td class="border-2 ">{{ $studentinfo->fullname }}</td>
                        <td class="border-2  ">{{ $studentinfo->fathername }}</td>
                        <td class="border-2  ">{{ $studentinfo->mothername }}</td>
                        <td class="border-2  w-[200px]">{{ $studentinfo->dob }}</td>
                        <td class="border-2  ">{{ $studentinfo->email }}</td>
                        <td class="border-2  ">{{ $studentinfo->mobile }}</td>
                        <td class="border-2 ">{{ $studentinfo->gender }}</td>
                        <td class="border-2  ">{{ $studentinfo->class }}</td>
                        <td class="border-2  w-[500px]">{{ $studentinfo->address }}</td>
                        <td class="border-2  w-[300px]"><a href="{{ route('student.edit', $studentinfo->id) }}" class="ml-[10px]  inline-block text-yellow-400 px-2 rounded-[8px]" wire:navigate>Edit</a> &nbsp; &nbsp;
                            <a href="" class="inline-block text-red-500 px-2 rounded-[8px]" wire:navigate>Delete</a></td>
                    </tr>
                    
                @endforeach

            </tbody>
        </table>
    </div>





</div>
