<?php

namespace App\Filament\Resources;

use App\Filament\Resources\Pages\CreateStudent;
use App\Filament\Resources\Pages\EditStudent;
use App\Filament\Resources\Pages\ListStudents;
use App\Filament\Resources\Schemas\StudentForm;
use App\Filament\Resources\Students\Schemas\StudentForm as SchemasStudentForm;
use App\Filament\Resources\Students\Tables\StudentsTable as TablesStudentsTable;
use App\Filament\Resources\Tables\StudentsTable;
use App\Models\Student;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class StudentResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'name_lengkap';

    public static function form(Schema $schema): Schema
    {
        return SchemasStudentForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return TablesStudentsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListStudents::route('/'),
            'create' => CreateStudent::route('/create'),
            'edit' => EditStudent::route('/{record}/edit'),
        ];
    }
}
