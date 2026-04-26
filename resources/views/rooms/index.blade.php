@extends('layouts.app')

@section('content')
<div class="form-panel">
    {{-- Left: Form --}}
    <div class="form-section">
        <form id="roomForm" method="POST" action="{{ route('rooms.store') }}">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="form-group">
                <label>Room ID:</label>
                <input type="text" id="roomIdDisplay" readonly>
            </div>

            <div class="form-group">
                <label>Room Type:</label>
                <input type="text" name="room_type" id="room_type" value="{{ old('room_type') }}">
            </div>

            <div class="form-group">
                <label>Description:</label>
                <input type="text" name="description" id="description" value="{{ old('description') }}">
            </div>

            <div class="form-group">
                <label>Price:</label>
                <input type="number" step="0.01" name="price" id="price" value="{{ old('price') }}">
            </div>

            <div class="btn-row">
                <button type="submit" onclick="setAdd()">Add</button>
                <button type="button" onclick="deleteRoom()">Delete</button>
            </div>
            <div class="btn-row">
                <button type="button" onclick="setUpdate()">Update</button>
                <a href="{{ route('menu') }}"><button type="button">Back</button></a>
            </div>
        </form>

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
                    <th>Room ID</th>
                    <th>Room Type</th>
                    <th>Price</th>
                </tr>
            </thead>
            <tbody>
                @foreach($rooms as $room)
                <tr onclick="selectRoom({{ $room->id }}, '{{ $room->room_type }}', '{{ addslashes($room->description) }}', '{{ $room->price }}', this)">
                    <td>{{ $room->id }}</td>
                    <td>{{ $room->room_type }}</td>
                    <td>{{ number_format($room->price, 2) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    let selectedId = null;

    function selectRoom(id, room_type, description, price, row) {
        selectedId = id;
        document.getElementById('roomIdDisplay').value = id;
        document.getElementById('room_type').value = room_type;
        document.getElementById('description').value = description;
        document.getElementById('price').value = price;

        document.querySelectorAll('tbody tr').forEach(r => r.classList.remove('selected'));
        row.classList.add('selected');
    }

    function setAdd() {
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('roomForm').action = "{{ route('rooms.store') }}";
    }

    function setUpdate() {
        if (!selectedId) { alert('Please select a room first.'); return; }
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('roomForm').action = `/rooms/${selectedId}`;
        document.getElementById('roomForm').submit();
    }

    function deleteRoom() {
        if (!selectedId) { alert('Please select a room first.'); return; }
        if (!confirm('Delete this room?')) return;
        const form = document.getElementById('deleteForm');
        form.action = `/rooms/${selectedId}`;
        form.submit();
    }
</script>
@endsection