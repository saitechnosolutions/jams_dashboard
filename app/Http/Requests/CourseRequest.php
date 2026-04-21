<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CourseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Add your gate / policy check here
    }

    public function rules(): array
    {
        return [
            // ── Core course fields ───────────────────────────────────────────
            'name'              => ['required', 'string', 'max:255'],
            'short_description' => ['required', 'string'],
            'duration'          => ['nullable', 'string', 'max:100'],
            'is_active'         => ['boolean'],
            'sort_order'        => ['integer', 'min:0'],
            'course_category_id'        => ['integer'],
            'per_batch_count'        => ['integer'],
            'non_sponsored_fees'        => ['nullable'],
            'sponsored_fees'        => ['nullable'],

            // E-Brochure (PDF only, max 5 MB)
            'ebrochure'         => ['nullable', 'file', 'mimes:pdf', 'max:5120'],
            'course_image'         => ['nullable', 'file', 'max:2024'],

            // ── Next Batch (repeatable rows) ─────────────────────────────────
            'batches'               => ['nullable', 'array'],
            'batches.*.label'       => ['required_with:batches', 'string', 'max:255'],
            'batches.*.value'       => ['required_with:batches', 'string', 'max:255'],
            'batches.*.sort_order'  => ['integer', 'min:0'],

            // ── Eligibility (repeatable rows) ────────────────────────────────
            'eligibilities'                 => ['nullable', 'array'],
            'eligibilities.*.category'      => ['required_with:eligibilities', 'string', 'max:255'],
            'eligibilities.*.description'   => ['required_with:eligibilities', 'string'],
            'eligibilities.*.sort_order'    => ['integer', 'min:0'],

            // ── Fees structure (repeatable rows) ─────────────────────────────
            'fees'                      => ['nullable', 'array'],
            'fees.*.fee_label'          => ['required_with:fees', 'string', 'max:255'],
            'fees.*.year_1_amount'      => ['required_with:fees', 'numeric', 'min:0'],
            'fees.*.year_2_amount'      => ['required_with:fees', 'numeric', 'min:0'],
            'fees.*.year_3_amount'      => ['required_with:fees', 'numeric', 'min:0'],
            'fees.*.fee_note'           => ['nullable', 'string'],
            'fees.*.sort_order'         => ['integer', 'min:0'],

            // ── Area of Study (repeatable rows) ──────────────────────────────
            'study_areas'                   => ['nullable', 'array'],
            'study_areas.*.title'           => ['required_with:study_areas', 'string', 'max:255'],
            'study_areas.*.description'     => ['nullable', 'string'],
            'study_areas.*.sort_order'      => ['integer', 'min:0'],

            // ── Laboratories (repeatable rows) ───────────────────────────────
            'laboratories'                  => ['nullable', 'array'],
            'laboratories.*.name'           => ['required_with:laboratories', 'string', 'max:255'],
            'laboratories.*.description'    => ['nullable', 'string'],
            'laboratories.*.sort_order'     => ['integer', 'min:0'],

            // ── Documents Needed (repeatable rows) ───────────────────────────
            'documents'                     => ['nullable', 'array'],
            'documents.*.document_name'     => ['required_with:documents', 'string', 'max:255'],
            'documents.*.is_mandatory'      => ['boolean'],
            'documents.*.note'              => ['nullable', 'string'],
            'documents.*.sort_order'        => ['integer', 'min:0'],

              // ── Rules Needed (repeatable rows) ───────────────────────────
            'rules'                     => ['nullable', 'array'],
            'rules.*.rules'     => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'                         => 'Course name is required.',
            'short_description.required'            => 'Short description is required.',
            'ebrochure.mimes'                        => 'E-Brochure must be a PDF file.',
            'ebrochure.max'                          => 'E-Brochure must not exceed 5 MB.',
            'batches.*.label.required_with'         => 'Batch label is required.',
            'batches.*.value.required_with'         => 'Batch value is required.',
            'eligibilities.*.category.required_with'=> 'Eligibility category is required.',
            'eligibilities.*.description.required_with' => 'Eligibility description is required.',
            'fees.*.fee_label.required_with'        => 'Fee label is required.',
            'fees.*.year_1_amount.required_with'    => 'Year 1 amount is required.',
            'fees.*.year_2_amount.required_with'    => 'Year 2 amount is required.',
            'fees.*.year_3_amount.required_with'    => 'Year 3 amount is required.',
            'study_areas.*.title.required_with'     => 'Study area title is required.',
            'laboratories.*.name.required_with'     => 'Laboratory name is required.',
            'documents.*.document_name.required_with' => 'Document name is required.',
        ];
    }
}
