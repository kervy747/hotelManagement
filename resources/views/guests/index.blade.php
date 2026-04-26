@extends('layouts.app')

@section('content')
<div class="form-panel">
    {{-- Left: Form --}}
    <div class="form-section">
        <form id="guestForm" method="POST" action="{{ route('guests.store') }}">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">
            <input type="hidden" name="guest_id_hidden" id="guestIdHidden">

            <div class="form-group">
                <label>Guest ID:</label>
                <input type="text" id="guestIdDisplay" readonly>
            </div>

            <div class="form-group">
                <label>Firstname:</label>
                <input type="text" name="firstname" id="firstname" value="{{ old('firstname') }}">
            </div>

            <div class="form-group">
                <label>Lastname:</label>
                <input type="text" name="lastname" id="lastname" value="{{ old('lastname') }}">
            </div>

            <div class="btn-row">
                <button type="submit" id="addBtn" onclick="setAdd()">Add</button>
                <button type="button" onclick="deleteGuest()">Delete</button>
            </div>
            <div class="btn-row">
                <button type="button" onclick="setUpdate()">Update</button>
                <a href="{{ route('menu') }}"><button type="button">Back</button></a>
            </div>
        </form>

        {{-- Hidden delete form --}}
        <form id="deleteForm" method="POST" style="display:none;">
            @csrf
            @method('DELETE')
        </form>
    </div>

    {{-- Right: Table --}}
    <div class="table-section">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Firstname</th>
                    <th>Lastname</th>
                </tr>
            </thead>
            <tbody>
                @foreach($guests as $guest)
                <tr onclick="selectGuest({{ $guest->id }}, '{{ $guest->firstname }}', '{{ $guest->lastname }}', this)">
                    <td>{{ $guest->id }}</td>
                    <td>{{ $guest->firstname }}</td>
                    <td>{{ $guest->lastname }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    let selectedId = null;

    function selectGuest(id, firstname, lastname, row) {
        selectedId = id;
        document.getElementById('guestIdDisplay').value = id;
        document.getElementById('guestIdHidden').value = id;
        document.getElementById('firstname').value = firstname;
        document.getElementById('lastname').value = lastname;

        document.querySelectorAll('tbody tr').forEach(r => r.classList.remove('selected'));
        row.classList.add('selected');
    }

    function setAdd() {
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('guestForm').action = "{{ route('guests.store') }}";
    }

    function setUpdate() {
        if (!selectedId) { alert('Please select a guest first.'); return; }
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('guestForm').action = `/guests/${selectedId}`;
        document.getElementById('guestForm').submit();
    }

    function deleteGuest() {
        if (!selectedId) { alert('Please select a guest first.'); return; }
        if (!confirm('Delete this guest?')) return;
        const form = document.getElementById('deleteForm');
        form.action = `/guests/${selectedId}`;
        form.submit();
    }
</script>
@endsection