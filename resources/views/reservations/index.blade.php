@extends('layouts.app')

@section('content')
<style>
    .form-group select { width: 160px; }
</style>

<div class="form-panel">
    {{-- Left: Form --}}
    <div class="form-section">
        <form id="resForm" method="POST" action="{{ route('reservations.store') }}">
            @csrf
            <input type="hidden" name="_method" id="formMethod" value="POST">

            <div class="form-group">
                <label>Res. ID:</label>
                <input type="text" id="resIdDisplay" readonly>
            </div>

            <div class="form-group">
                <label>Guest:</label>
                <select name="guest_id" id="guest_id">
                    <option value="">-- Select Guest --</option>
                    @foreach($guests as $guest)
                        <option value="{{ $guest->id }}">{{ $guest->id }} - {{ $guest->firstname }} {{ $guest->lastname }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Room:</label>
                <select name="room_id" id="room_id">
                    <option value="">-- Select Room --</option>
                    @foreach($rooms as $room)
                        <option value="{{ $room->id }}">{{ $room->id }} - {{ $room->room_type }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label>Check-in:</label>
                <input type="date" name="check_in" id="check_in" value="{{ old('check_in') }}">
            </div>

            <div class="form-group">
                <label>Check-out:</label>
                <input type="date" name="check_out" id="check_out" value="{{ old('check_out') }}">
            </div>

            <div class="form-group">
                <label>Status:</label>
                <select name="status" id="status">
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>

            <div class="btn-row">
                <button type="submit" onclick="setAdd()">Add</button>
                <button type="button" onclick="deleteReservation()">Delete</button>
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
                    <th>ID</th>
                    <th>Guest</th>
                    <th>Room</th>
                    <th>Check-in</th>
                    <th>Check-out</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($reservations as $res)
                <tr onclick="selectReservation(
                    {{ $res->id }},
                    {{ $res->guest_id }},
                    {{ $res->room_id }},
                    '{{ $res->check_in->format('Y-m-d') }}',
                    '{{ $res->check_out->format('Y-m-d') }}',
                    '{{ $res->status }}',
                    this
                )">
                    <td>{{ $res->id }}</td>
                    <td>{{ $res->guest->firstname }} {{ $res->guest->lastname }}</td>
                    <td>{{ $res->room->room_type }}</td>
                    <td>{{ $res->check_in->format('Y-m-d') }}</td>
                    <td>{{ $res->check_out->format('Y-m-d') }}</td>
                    <td>{{ ucfirst($res->status) }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<script>
    let selectedId = null;

    function selectReservation(id, guest_id, room_id, check_in, check_out, status, row) {
        selectedId = id;
        document.getElementById('resIdDisplay').value = id;
        document.getElementById('guest_id').value = guest_id;
        document.getElementById('room_id').value = room_id;
        document.getElementById('check_in').value = check_in;
        document.getElementById('check_out').value = check_out;
        document.getElementById('status').value = status;

        document.querySelectorAll('tbody tr').forEach(r => r.classList.remove('selected'));
        row.classList.add('selected');
    }

    function setAdd() {
        document.getElementById('formMethod').value = 'POST';
        document.getElementById('resForm').action = "{{ route('reservations.store') }}";
    }

    function setUpdate() {
        if (!selectedId) { alert('Please select a reservation first.'); return; }
        document.getElementById('formMethod').value = 'PUT';
        document.getElementById('resForm').action = `/reservations/${selectedId}`;
        document.getElementById('resForm').submit();
    }

    function deleteReservation() {
        if (!selectedId) { alert('Please select a reservation first.'); return; }
        if (!confirm('Delete this reservation?')) return;
        const form = document.getElementById('deleteForm');
        form.action = `/reservations/${selectedId}`;
        form.submit();
    }
</script>
@endsection