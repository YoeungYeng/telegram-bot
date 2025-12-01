<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Telegram\Bot\Laravel\Facades\Telegram;

class TelegrameController extends Controller
{
    // public function sendMessage()

    private $chatId = "872106208";
    public function index()
    {
        $tasks = Task::all();

        return view("task.index", compact('tasks'));
    }

    // method for create
    public function create()
    {
        return view('task.create');
    }
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
        ]);

        // create task
        $task = Task::create([
            'title' => $request->title,
        ]);
        Telegram::sendMessage([
            'chat_id' => $this->chatId,
            'text' => "New Task Added: {$task->title}",
        ]);

        return redirect()->route('tasks.index');
    }

    // edit
    public function edit($id)
    {
        $task = Task::find($id);
        return view('task.edit', compact('task'));
    }

    // update
    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required',
        ]);

        $task = Task::find($id);
        $task->update([
            'title' => $request->title,
        ]);

        Telegram::sendMessage([
            'chat_id' => $this->chatId,
            'text' => "Task Updated: {$task->title}",
        ]);

        return redirect()->route('tasks.index');
    }

    // delete
    public function destroy($id)
    {
        $task = Task::find($id);
        

        Telegram::sendMessage([
            'chat_id' => $this->chatId,
            'text' => "Task Deleted: {$task->title}",
        ]);

        $task->delete();
        return redirect()->route('tasks.index');
    }
    public function getUpdates()
    {
        $updates = Telegram::getUpdates();
        return $updates;
    }
}
