<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // \App\Models\User::factory(10)->create();

         \App\Models\User::factory()->create([
             'name' => 'Test User',
             'email' => 'test@example.com',
             'password' =>  Hash::make('123123'),
             'is_manager' =>  1,
         ]);

         \App\Models\User::factory()->create([
             'name' => 'Normal User',
             'email' => 'normal@example.com',
             'password' =>  Hash::make('123123'),
             'is_manager' =>  0,
         ]);

         $survey =\App\Models\Survey::create([
            'title' => 'Achievement Goal Questionnaire-Revised (AGQ-R)',
            'description' => 'Achievement Goal Questionnaire-Revised (AGQ-R)',
            'step' => 1,
         ]);

         \App\Models\Question::create([
             'description' => 'My aim is to completely master the tasks offered in this seminar.',
             'type' => \App\Models\Survey::MASTERY_APPROACH,
             'survey_id' =>  $survey->id,
         ]);

         \App\Models\Question::create([
             'description' => 'I am striving to do well compared to other students.',
             'type' => \App\Models\Survey::PERFORMANCE_APPROACH,
             'survey_id' =>  $survey->id,
         ]);

         \App\Models\Question::create([
             'description' => 'My goal is to learn as much as possible.',
             'type' => \App\Models\Survey::MASTERY_APPROACH,
             'survey_id' =>  $survey->id,
         ]);

         \App\Models\Question::create([
             'description' => 'My aim is to perform well relative to other students.',
             'type' => \App\Models\Survey::PERFORMANCE_APPROACH,
             'survey_id' =>  $survey->id,
         ]);

         \App\Models\Question::create([
             'description' => 'My aim is to avoid learning less than I possibly could.',
             'type' => \App\Models\Survey::MASTERY_AVOIDANCE,
             'survey_id' =>  $survey->id,
         ]);

         \App\Models\Question::create([
             'description' => 'My goal is to avoid performing poorly compared to others.',
             'type' => \App\Models\Survey::PERFORMANCE_AVOIDANCE,
             'survey_id' =>  $survey->id,
         ]);

         \App\Models\Question::create([
             'description' => 'I am striving to grasp the skills in this seminar as thoroughly as possible.',
             'type' => \App\Models\Survey::MASTERY_APPROACH,
             'survey_id' =>  $survey->id,
         ]);

         \App\Models\Question::create([
             'description' => 'My goal is to perform better than the other students.',
             'type' => \App\Models\Survey::PERFORMANCE_APPROACH,
             'survey_id' =>  $survey->id,
         ]);

         \App\Models\Question::create([
             'description' => 'My goal is to avoid learning less than it is possible to learn.',
             'type' => \App\Models\Survey::MASTERY_AVOIDANCE,
             'survey_id' =>  $survey->id,
         ]);

         \App\Models\Question::create([
             'description' => 'I am striving to avoid performing worse than others.',
             'type' => \App\Models\Survey::PERFORMANCE_AVOIDANCE,
             'survey_id' =>  $survey->id,
         ]);

         \App\Models\Question::create([
             'description' => 'I am striving to avoid an incomplete understanding of the skills in this seminar.',
             'type' => \App\Models\Survey::MASTERY_AVOIDANCE,
             'survey_id' =>  $survey->id,
         ]);

         \App\Models\Question::create([
             'description' => 'My aim is to avoid doing worse than other students.',
             'type' => \App\Models\Survey::PERFORMANCE_AVOIDANCE,
             'survey_id' =>  $survey->id,
         ]);


        $survey =\App\Models\Survey::create([
            'title' => 'Training',
            'description' => 'Users will watch the video below and questions will be asked about it at the end of the session.',
            'step' => 2,
         ]);

        \App\Models\Question::create([
             'description' => 'Excel tutorial for beginners',
             'link' => 'https://www.youtube.com/embed/0tdlR1rBwkM',
             'survey_id' =>  $survey->id,
             'type' => '1',
         ]);


        \App\Models\Question::create([
             'description' => 'Introduction to Spreadsheet',
             'link' => 'https://www.youtube.com/embed/_wLDoQ2Ex-Q',
             'survey_id' =>  $survey->id,
             'type' => '2',
         ]);

        \App\Models\Question::create([
             'description' => 'What is a spreadsheet',
             'link' => 'https://www.youtube.com/embed/XYGubkLrRtA',
             'survey_id' =>  $survey->id,
             'type' => '3',
         ]);

        \App\Models\Question::create([
             'description' => 'Basic excel formulas and functions',
             'link' => 'https://www.youtube.com/embed/y1126PQ5zRU',
             'survey_id' =>  $survey->id,
             'type' => '4',
         ]);


        $survey =\App\Models\Survey::create([
            'title' => 'QUIZ',
            'description' => 'After watching all the videos, users should attempt these questions below to know which categories has the best performance. Answers to the questions below are underlined accordingly.',
            'step' => 3,
         ]);


        self::createQuestionAnswear($survey, 'In a spreadsheet, letters are used to represent ____________________', ['Columns', 'Blocks', 'Rows', 'Cells'], 'Columns');
        
        self::createQuestionAnswear($survey, 'A numeric data analysis tool that allows us to create a computerized ledger.', ['Mathematical Package', 'Graphics package', 'Spreadsheet package', 'Word processing package'], 'Spreadsheet package');

        self::createQuestionAnswear($survey, '______________ help us to see patterns.', ['Charts', 'Graphs', 'Spreadsheets', 'Calculations'], 'Charts');


        self::createQuestionAnswear($survey, 'In a computer spreadsheet, to choose built in function we used is', ['Defined function', 'Function finder', 'Built in function', 'Paste function'], 'Paste function');

        self::createQuestionAnswear($survey, 'In a computer spreadsheet, tool used to construct formulas is called', ['Formula bar', 'Filter', 'Auditing toolbar', 'Format printer'], 'Formula bar');


        self::createQuestionAnswear($survey, 'Computer spreadsheet cell that is highlighted with a heavy border is a', ['Active cell', 'Cell containing a formula', 'Locked cell', 'Cell'], 'Active cell');

        self::createQuestionAnswear($survey, 'Vertical dimension of a computer spreadsheet is called', ['Row', 'Column', 'Record', 'Field'], 'Column');

        self::createQuestionAnswear($survey, 'In a computer spreadsheet, block of cells is called', ['Range', 'Column', 'Workbook', 'Function'], 'Range');

        self::createQuestionAnswear($survey, 'In a computer spreadsheet, which is true if current or active cell is B4 and you pressed Enter key?', ['You will be in the cell A1', 'You will be in the cell B5', 'You will be in the cell B3', 'You will be in the cell B6'], 'You will be in the cell B5');        

        self::createQuestionAnswear($survey, 'In computer spreadsheet, a workbook is a group of', ['Many rows', 'Many columns', 'Worksheet', 'Least number of column'], 'Worksheet');

        self::createQuestionAnswear($survey, 'Faster way to change horizontal alignment in a computer document is', ['Align left', 'Center', 'Align right', 'All of these'], 'All of these');

        self::createQuestionAnswear($survey, 'Title bar in MS-Excel displays name of the', ['Worksheet', 'Workbook', 'Formula', 'Location'], 'Workbook');

        self::createQuestionAnswear($survey, 'In a computer spreadsheet, a preprogrammed Formula is basically a', ['Function', 'Cell', 'Graph', 'Range'], 'Function');

        self::createQuestionAnswear($survey, 'In a computer, page orientation is changed through', ['Page setup dialog box', 'Setup dialog box', 'Paper dialog box', 'Print dialog box'], 'Page setup dialog box');

        self::createQuestionAnswear($survey, 'In a computer, graphics representation of data is named as', ['Chart', 'Graphics', 'Picture', 'Figure'], 'Chart');
    }


    public function createQuestionAnswear($survey, $desc, $answers, $goodA){
        $question = \App\Models\Question::create([
             'description' => $desc,
             'survey_id' =>  $survey->id,
         ]);

        foreach ($answers as $answer){
            $is_good = $answer === $goodA ? 1:0;

            \App\Models\Answer::create([
                 'description' => $answer,
                 'question_id' =>  $question->id,
                 'is_good' =>  $is_good
            ]);
        }
    }
    
}
