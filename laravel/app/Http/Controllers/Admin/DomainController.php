<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\DomainRequest;
use App\Models\Domain;
use App\Services\Admin\DomainService;
use Illuminate\Http\Request;

use Illuminate\Support\Carbon;

class DomainController extends Controller
{
    protected $domainService;

    public function __construct(DomainService $domainService)
    {
        $this->domainService = $domainService;
    }

    public function index(Request $request)
    {
        $filters = $request->all(
            'keyword',
            'status',
            'dateRange'
        );

        $domains = $this->domainService->list($filters, 10);

        return view('admin.domains.index', [
            'domains' => $domains,
            'filters' => $filters
        ]);
    }

    public function create()
    {
        return view('admin.domains.create', [
            'domain' => new Domain()
        ]);
    }

    public function store(DomainRequest $request)
    {
        $success = $this->domainService->create($request->validated());

        return $success
            ? redirect()->route('admin.domains.index')->with('success', 'Domain created successfully.')
            : redirect()->back()->with('error', 'Failed to create domain.');
    }

    public function edit(Domain $domain)
    {
        return view('admin.domains.create', [
            'domain' => $domain,
        ]);
    }

    public function update(DomainRequest $request, Domain $domain)
    {
        $success = $this->domainService->update($domain, $request->validated());

        return $success
            ? redirect()->route('admin.domains.index')->with('success', 'Domain updated successfully.')
            : redirect()->back()->with('error', 'Failed to update domain.');
    }

    public function destroy(Domain $domain)
    {
        $success = $this->domainService->delete($domain);

        return $success
            ? redirect()->route(route: 'admin.domains.index')->with('success', 'Domain deleted successfully.')
            : redirect()->back()->with('error', 'Failed to delete domain.');
    }

    public function bulkDelete(Request $request)
    {
        $ids = $request->input('ids');
        $success = $this->domainService->bulkDelete(data: $ids);

        return response()->json([
            'data' => $success,
            'message' => 'Delete domains successfully.'
        ]);
    }

    public function changeStatus(Domain $domain, Request $request)
    {
        $domain->update([
            'status' => $request->value ? Domain::ACTIVE : Domain::DISABLE,
        ]);

        return response()->json([
            'changed' => true
        ]);
    }
}
