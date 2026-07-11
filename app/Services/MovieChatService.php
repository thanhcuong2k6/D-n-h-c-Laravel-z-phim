<?php

namespace App\Services;

use App\Models\Movie;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MovieChatService
{
    protected string $apiKey;
    protected string $apiUrl;

    public function __construct()
    {
        $this->apiKey = config('services.gemini.api_key', env('GEMINI_API_KEY', ''));
        $this->apiUrl = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-flash-latest:generateContent';
    }

    public function generateResponse(string $message): string
    {
        if (empty($this->apiKey)) {
            return "Hiện tại tôi đang ở chế độ ngoại tuyến vì chưa được cài đặt API Key của Gemini. \n\nVui lòng thêm `GEMINI_API_KEY=your_key` vào file `.env` để tôi có thể kết nối với não bộ của mình nhé! 😊\n\n(Nếu bạn chưa có key, hãy lấy miễn phí tại Google AI Studio)";
        }

        try {
            $context = $this->buildContext();
            $systemPrompt = "Bạn là 'CineBot', một trợ lý rạp chiếu phim thân thiện, nhiệt tình cho ứng dụng đặt vé 'Z-PHIM'. " .
                "Hãy trả lời các câu hỏi của người dùng về phim, suất chiếu, và việc đặt vé. " .
                "Luôn luôn trả lời bằng Tiếng Việt. Giữ câu trả lời ngắn gọn, thân thiện, và định dạng đẹp mắt. Không dùng tiêu đề markdown (như # hay ##), chỉ dùng văn bản thuần túy với emoji và gạch đầu dòng nếu cần.\n\n" .
                "Đây là dữ liệu phim hiện tại trong cơ sở dữ liệu của chúng ta:\n" . $context;

            $payload = [
                'system_instruction' => [
                    'parts' => [
                        ['text' => $systemPrompt]
                    ]
                ],
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => $message]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'maxOutputTokens' => 800,
                ]
            ];

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl . '?key=' . $this->apiKey, $payload);

            if ($response->successful()) {
                $data = $response->json();
                return $data['candidates'][0]['content']['parts'][0]['text'] ?? "Xin lỗi, tôi không thể xử lý yêu cầu đó.";
            }

            Log::error('Gemini API Error', ['status' => $response->status(), 'body' => $response->body()]);
            return "Xin lỗi, hiện tại não bộ của tôi đang bị gián đoạn kết nối. Vui lòng thử lại sau nhé! 🎬";

        } catch (\Exception $e) {
            Log::error('Chatbot Exception: ' . $e->getMessage());
            return "Rất tiếc! Đã có lỗi xảy ra từ phía hệ thống. Vui lòng thử lại sau.";
        }
    }

    protected function buildContext(): string
    {
        $movies = Movie::with('genres')->get();
        $context = "";

        if ($movies->isEmpty()) {
            return "Hiện tại không có phim nào đang chiếu.";
        }

        foreach ($movies as $movie) {
            $genres = $movie->genres->pluck('name')->implode(', ');
            $context .= "- {$movie->title} (Thời lượng: {$movie->duration} phút, Phát hành: {$movie->release_date?->format('d/m/Y')}, Thể loại: {$genres})\n";
            $context .= "  Mô tả tóm tắt: " . substr($movie->description, 0, 150) . "...\n";
        }

        return $context;
    }
}
