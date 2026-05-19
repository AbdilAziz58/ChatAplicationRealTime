<x-app-layout>
    <div data-auth-user-id="{{ auth()->id() }}" class="max-w-7xl mx-auto py-6 px-4">

        <h1 class="text-3xl font-extrabold mb-6 bg-white rounded-xl shadow px-5 py-3 inline-block">
            <span class="text-blue-600">Chat</span><span class="text-green-600">Aplication</span>
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

            <div class="bg-white p-4 rounded-xl shadow-md">

                <h2 class="text-xl font-bold mb-4 text-gray-800">
                    Daftar Pengguna
                </h2>

                <button
                    onclick="setGroupChat()"
                    class="w-full bg-green-500 hover:bg-green-600 text-white font-bold py-3 px-4 rounded-xl mb-3 transition"
                >
                    Chat Group
                </button>

                @foreach ($users as $user)

                    <button
                        onclick="setPrivateChat({{ $user->id }}, '{{ $user->name }}')"
                        class="user-item block w-full text-left border border-gray-200 rounded-xl p-4 mb-3 hover:bg-blue-50 transition"
                        data-user-id="{{ $user->id }}"
                    >

                        <div class="font-bold text-gray-800">
                            {{ $user->name }}
                        </div>

                        <div class="text-sm mt-1">
                            Status:

                            <span class="status {{ $user->is_online ? 'text-green-600' : 'text-gray-500' }}">
                                {{ $user->is_online ? 'online' : 'offline' }}
                            </span>
                        </div>

                    </button>

                @endforeach

            </div>

            <div class="md:col-span-2 bg-white p-4 rounded-xl shadow-md">

                <div class="flex justify-between items-center mb-4">

                    <h2 id="chat-title" class="text-2xl font-bold text-gray-800">
                        Chat Group
                    </h2>

                </div>

                <div
                    id="messages"
                    class="border border-gray-200 h-96 p-4 overflow-y-scroll mb-3 bg-gray-50 rounded-xl"
                >

                    @foreach ($messages as $message)

                        @php
                            $isMine = $message->sender_id === auth()->id();
                        @endphp

                        <div class="mb-3 flex {{ $isMine ? 'justify-end' : 'justify-start' }}">

                            <div class="{{ $isMine ? 'bg-blue-500 text-white' : 'bg-gray-200 text-gray-900' }} max-w-md px-4 py-3 rounded-2xl shadow break-words">

                                <div class="text-xs font-bold mb-1">
                                    {{ $message->sender->name }}
                                </div>

                                <div>
                                    {{ $message->message }}
                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                <form id="chat-form" class="flex gap-2">

                    @csrf

                    <input type="hidden" id="receiver_id" name="receiver_id">

                    <input
                        type="hidden"
                        id="group_name"
                        name="group_name"
                        value="general"
                    >

                    <input
                        type="text"
                        id="message"
                        name="message"
                        class="border border-gray-300 rounded-xl w-full p-3 focus:ring-2 focus:ring-blue-400 focus:outline-none"
                        placeholder="Tulis pesan..."
                        required
                    >

                    <button
                        type="submit"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold transition"
                    >
                        Kirim
                    </button>

                </form>

            </div>

        </div>

    </div>
</x-app-layout>