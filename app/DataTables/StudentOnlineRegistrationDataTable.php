<?php

namespace App\DataTables;

use App\Models\ApplicantPersonal;
use App\Models\Application;
use App\Models\StudentOnlineRegistration;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Button;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Html\Editor\Editor;
use Yajra\DataTables\Html\Editor\Fields;
use Yajra\DataTables\Services\DataTable;

class StudentOnlineRegistrationDataTable extends DataTable
{
    /**
     * Build the DataTable class.
     *
     * @param QueryBuilder<StudentOnlineRegistration> $query Results from query() method.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            // ->addColumn('action', 'studentonlineregistration.action')
            ->addColumn('application_id', function ($query) {

    $refNo = $query->application?->reference_no;
    $id = $query->application?->id;

    return '<a href="/admin/applications/'.$id.'">'.$refNo.'</a>';
})

->addColumn('status', function($query){
    return $query->application?->status;
})
            ->rawColumns(['application_id'])
            ->setRowId('id');
    }

    /**
     * Get the query source of dataTable.
     *
     * @return QueryBuilder<StudentOnlineRegistration>
     */
    public function query(ApplicantPersonal $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * Optional method if you want to use the html builder.
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
        ->setTableId('online-registration-table')
        ->columns($this->getColumns())
        ->minifiedAjax()

        ->orderBy(1)
        ->selectStyleSingle()

->fixedColumns(true);
    }

    /**
     * Get the dataTable columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('id')->title('S.No'),
            Column::make('application_id')->title('Reference No'),
            Column::make('full_name')->title('Candidate Name'),
            Column::make('date_of_birth')->title('Date Of Birth'),
            Column::make('candidate_mobile')->title('Mobile No'),
            Column::make('gender')->title('Gender'),
            Column::make('candidate_email')->title('E-mail'),
            Column::make('status')->title('Status'),
        ];
    }

    /**
     * Get the filename for export.
     */
    protected function filename(): string
    {
        return 'StudentOnlineRegistration_' . date('YmdHis');
    }
}