<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>授業の登録</title>
</head>
<body>
    <h1>授業の登録</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/entries" method="POST">
        @csrf

        <div>
            <label for="day">曜日</label>
            <select id="day" name="day" required>
                <option value="">選択してください</option>
                @foreach ([1 => '月', 2 => '火', 3 => '水', 4 => '木', 5 => '金'] as $day => $name)
                    <option value="{{ $day }}" @selected(old('day') == $day)>{{ $name }}曜日</option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="period">時限</label>
            <input id="period" type="number" name="period" min="1" max="6" value="{{ old('period') }}" required>
        </div>

        <div>
            <label for="title">授業名</label>
            <input id="title" type="text" name="title" value="{{ old('title') }}" required>
        </div>

        <div>
            <label for="room">教室</label>
            <input id="room" type="text" name="room" value="{{ old('room') }}">
        </div>

        <button type="submit">登録</button>
    </form>
</body>
</html>
