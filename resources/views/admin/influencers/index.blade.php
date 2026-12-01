<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Influencers | Enox</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f5f6fa;
            padding: 30px;
        }

        .container {
            max-width: 1200px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .header h2 {
            color: #222;
        }

        .add-btn {
            background: #111;
            color: #fff;
            padding: 12px 20px;
            border-radius: 6px;
            text-decoration: none;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: #fff;
        }

        th,
        td {
            padding: 16px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        th {
            background: #fafafa;
        }

        .influencer-img {
            width: 55px;
            height: 55px;
            object-fit: cover;
            border-radius: 6px;
        }

        .empty-message {
            text-align: center;
            padding: 30px;
            color: #777;
        }
    </style>
</head>

<body>

    <div class="container">

        <div class="header">
            <h2>Manage Influencers</h2>

            <a href="{{ route('admin.influencers.create') }}" class="add-btn">
                + Add Influencer
            </a>
        </div>

        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Category</th>
                    <th>Name</th>
                    <th>Instagram Name</th>
                    <th>Instagram Url</th>
                    <th>Video Url</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($influencers as $influencer)
                    <tr>
                        <td>
                            @if ($influencer->image)
                                <img src="{{ asset($influencer->image) }}" class="influencer-img"
                                    alt="{{ $influencer->name }}">
                            @else
                                No Image
                            @endif
                        </td>

                        <td>{{ $influencer->category_name }}</td>

                        <td>{{ $influencer->name }}</td>

                        <td>{{ $influencer->instagram_name }}</td>
                        <td>{{ $influencer->instagram_url_link }}</td>
                        <td>
                            <div
                                style="
                                    max-width: 200px;
                                    overflow: hidden;
                                    overflow-wrap: anywhere;
                                    display: -webkit-box;
                                    -webkit-line-clamp: 2;
                                    -webkit-box-orient: vertical;
                                ">
                                {{ $influencer->video_url }}
                            </div>
                        </td>
                        <td>Actions coming soon</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="empty-message">
                            No influencers found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        @if (session('success'))
            <div style="background: #d1fae5; color: #065f46; padding: 12px; margin-bottom: 20px; border-radius: 6px;">
                {{ session('success') }}
            </div>
        @endif

    </div>

</body>

</html>
