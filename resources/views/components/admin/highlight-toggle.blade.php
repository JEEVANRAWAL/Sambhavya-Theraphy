@props(['route', 'data', 'column' => 'highlighted'])

<div class="form-check form-switch">
  <input class="form-check-input pointer" type="checkbox" @checked($data[$column]) data-toggle="modal"
    data-target="#exampleModalCenter" onclick="openModal('{{ $route }}')">
</div>
