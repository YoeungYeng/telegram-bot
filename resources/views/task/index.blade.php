@extends("layout")

@section("content")

<h2> Tasks with Telegram Bot🤖🤖🤖</h2>

<a href="{{ route("tasks.create") }}" class="btn btn-primary"> Add Tasks  </a>

<table class="table mt-2">
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Action</th>
    </tr>

    @foreach ($tasks as $task)
        <tr>
            <td> {{$task->id}} </td>
            <td> {{$task->title}} </td>
            <td>
            <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-warning">Edit</a>

            <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger">Delete</button>
            </form>
        </td>
        </tr>
    @endforeach
</table>