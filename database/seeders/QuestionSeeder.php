<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Enums\QuestionDifficulty;
use App\Enums\QuestionType;
use App\Models\Question;
use App\Models\QuestionCategory;
use Illuminate\Database\Seeder;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $categories = QuestionCategory::all()->keyBy('code');

        $questions = [
            'LISTENING' => [
                [
                    'title' => 'What is the main idea of the audio passage?',
                    'passage' => null,
                    'audio_path' => '/audio/listening-main-idea.mp3',
                    'question_type' => QuestionType::MultipleChoice,
                    'difficulty' => QuestionDifficulty::Easy,
                    'points' => 2,
                    'explanation' => 'The speaker mainly discusses improvements in public transportation.',
                    'status' => 'active',
                    'options' => [
                        ['option_text' => 'It focuses on public transportation improvements.', 'is_correct' => true, 'sort_order' => 0],
                        ['option_text' => 'It focuses on environmental policies.', 'is_correct' => false, 'sort_order' => 1],
                        ['option_text' => 'It focuses on urban housing trends.', 'is_correct' => false, 'sort_order' => 2],
                        ['option_text' => 'It focuses on digital education.', 'is_correct' => false, 'sort_order' => 3],
                    ],
                ],
                [
                    'title' => 'Listen to the dialogue and choose the correct response.',
                    'passage' => null,
                    'audio_path' => '/audio/listening-dialogue.mp3',
                    'question_type' => QuestionType::MultipleChoice,
                    'difficulty' => QuestionDifficulty::Medium,
                    'points' => 2,
                    'explanation' => 'The woman is declining an invitation politely.',
                    'status' => 'active',
                    'options' => [
                        ['option_text' => 'She accepts the invitation.', 'is_correct' => false, 'sort_order' => 0],
                        ['option_text' => 'She politely declines.', 'is_correct' => true, 'sort_order' => 1],
                        ['option_text' => 'She asks for more details.', 'is_correct' => false, 'sort_order' => 2],
                        ['option_text' => 'She offers an alternative date.', 'is_correct' => false, 'sort_order' => 3],
                    ],
                ],
            ],
            'GRAMMAR' => [
                [
                    'title' => 'Choose the correct verb form.',
                    'passage' => null,
                    'audio_path' => null,
                    'question_type' => QuestionType::MultipleChoice,
                    'difficulty' => QuestionDifficulty::Easy,
                    'points' => 1,
                    'explanation' => '"Has finished" is the correct present perfect form.',
                    'status' => 'active',
                    'options' => [
                        ['option_text' => 'She has finished her project.', 'is_correct' => true, 'sort_order' => 0],
                        ['option_text' => 'She have finished her project.', 'is_correct' => false, 'sort_order' => 1],
                        ['option_text' => 'She had finish her project.', 'is_correct' => false, 'sort_order' => 2],
                        ['option_text' => 'She finished her project.', 'is_correct' => false, 'sort_order' => 3],
                    ],
                ],
                [
                    'title' => 'Identify if the sentence is correct.',
                    'passage' => null,
                    'audio_path' => null,
                    'question_type' => QuestionType::TrueFalse,
                    'difficulty' => QuestionDifficulty::Easy,
                    'points' => 1,
                    'explanation' => 'The sentence is grammatically correct.',
                    'status' => 'active',
                    'options' => [
                        ['option_text' => 'True', 'is_correct' => true, 'sort_order' => 0],
                        ['option_text' => 'False', 'is_correct' => false, 'sort_order' => 1],
                    ],
                ],
                [
                    'title' => 'Fill in the blank with the correct word.',
                    'passage' => 'I am looking forward ___ your reply.',
                    'audio_path' => null,
                    'question_type' => QuestionType::FillInBlank,
                    'difficulty' => QuestionDifficulty::Medium,
                    'points' => 1,
                    'explanation' => 'The correct preposition is "to".',
                    'status' => 'active',
                    'options' => [
                        ['option_text' => 'to', 'is_correct' => true, 'sort_order' => 0],
                        ['option_text' => 'for', 'is_correct' => false, 'sort_order' => 1],
                        ['option_text' => 'at', 'is_correct' => false, 'sort_order' => 2],
                        ['option_text' => 'on', 'is_correct' => false, 'sort_order' => 3],
                    ],
                ],
            ],
            'READING' => [
                [
                    'title' => 'According to the passage, what is true?',
                    'passage' => 'The Amazon rainforest produces about 20% of the world\'s oxygen and covers over 5.5 million square kilometers. It is home to millions of species and plays a critical role in regulating the global climate.',
                    'audio_path' => null,
                    'question_type' => QuestionType::MultipleChoice,
                    'difficulty' => QuestionDifficulty::Medium,
                    'points' => 2,
                    'explanation' => 'The passage states the Amazon produces about 20% of global oxygen.',
                    'status' => 'active',
                    'options' => [
                        ['option_text' => 'The Amazon produces about 20% of global oxygen.', 'is_correct' => true, 'sort_order' => 0],
                        ['option_text' => 'The Amazon is smaller than Europe.', 'is_correct' => false, 'sort_order' => 1],
                        ['option_text' => 'The Amazon has no impact on climate.', 'is_correct' => false, 'sort_order' => 2],
                        ['option_text' => 'The Amazon is located in Africa.', 'is_correct' => false, 'sort_order' => 3],
                    ],
                ],
            ],
            'WRITING' => [
                [
                    'title' => 'Write a short paragraph about your favorite hobby.',
                    'passage' => null,
                    'audio_path' => null,
                    'question_type' => QuestionType::Writing,
                    'difficulty' => QuestionDifficulty::Medium,
                    'points' => 5,
                    'explanation' => 'Answers are evaluated by the instructor.',
                    'status' => 'active',
                    'options' => [
                        ['option_text' => 'Use present tense and descriptive words.', 'is_correct' => true, 'sort_order' => 0],
                    ],
                ],
            ],
        ];

        foreach ($questions as $code => $categoryQuestions) {
            $category = $categories[$code] ?? null;

            if (! $category) {
                continue;
            }

            foreach ($categoryQuestions as $questionData) {
                $options = $questionData['options'];
                unset($questionData['options']);

                $question = new Question($questionData);
                $question->category()->associate($category);
                $question->save();

                foreach ($options as $option) {
                    $question->options()->create($option);
                }
            }
        }
    }
}