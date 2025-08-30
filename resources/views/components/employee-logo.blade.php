@props(['employee', 'width' => 90])

<img src="{{ asset ($employee->logo) ?? assert ('storage/'. $employee->logo) }}"
     class="rounded-xl"
     width="{{ $width }}"
     alt="" />

