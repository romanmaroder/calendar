<?php

namespace App\Http\Controllers\Client;

use App\Actions\PhoneMetaAction;
use App\Http\Controllers\Controller;
use App\Http\Requests\Client\AvatarClientRequest;
use App\Http\Requests\Client\StoreClientRequest;
use App\Http\Requests\Client\UpdateClientRequest;
use App\Http\Resources\Client\ClientResource;
use App\Models\Client;
use App\Services\AvatarService;
use App\Services\ClientArchiveService;
use App\Services\ClientAvailabilityService;
use App\Services\ClientService;
use App\Services\TranslationService;
use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class ClientController extends Controller
{

    public function __construct(
        public readonly ClientAvailabilityService $availabilityService,
        private readonly ClientService $clientService,
        private readonly ClientArchiveService $archiveService,
        private readonly TranslationService $translationService,
        private AvatarService $avatars
    )
    {
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $clients = $this->clientService->index($request); // Использует ClientService
        $translations = $this->translationService->forClientPage();

        return Inertia::render('client/Index', [
            'clients' => ClientResource::collection($clients),
            'translations' => $translations,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return Inertia::render('client/Create',[
            'translations'=>TranslationService::forClientCreatePage()
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreClientRequest $request)
    {
        if (!$request->user()->can('clients.create')) {
            abort(403, 'Недостаточно прав для создания клиента');
        }

        $client = $this->clientService->store($request->validated());

        return to_route('clients.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Client $client)
    {
        if ($client->trashed()) {
            return Inertia::render('client/Show', [
                'client' => $client,
                'isDeleted' => true,
                'translations'=>TranslationService::forClientShowPage(),
                'availabilities' => $this->availabilityService->listByClient($client->id),
            ]);
        }
        return Inertia::render('client/Show', ['client' => $client, 'isDeleted' => false,'translations'=>TranslationService::forClientShowPage()]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {

        return Inertia::render('client/Edit', [
            'client' => $client->load('availabilities'),
            //'availabilities' => $this->availabilityService->listByClient($client->id),
            'translations'=>TranslationService::forClientUpdatePage()
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClientRequest $request, Client $client)
    {

        if (!$request->user()->can('clients.edit')) {
            abort(403, 'Недостаточно прав для создания клиента');
        }

        $this->clientService->update($client, $request->validated());

        return to_route('clients.index');
    }

    public function avatar(AvatarClientRequest $request, Client $client)
    {
        $request->validated();

        // Загрузка нового файла
        if ($request->hasFile('avatar')) {
            $this->avatars->delete($client->avatar); // убрать старый, если был

            $path = $request->file('avatar')->store(AvatarService::DIR, 'public');

            $client->update(['avatar' => $path]);

            return response()->json([
                                        'success'    => true,
                                        'avatar_url' => $this->avatars->url($path),
                                        'message'    => __('toast.has_been_updated'),
                                        'code'       => 200,
                                    ]);
        }

        // Без файла — просто снимаем аватар
        if ($client->avatar) {
            $this->avatars->delete($client->avatar);
        }
        $client->update(['avatar' => null]);

        return back()->with('success', __('toast.has_been_updated'));
    }


    public function archive(Request $request)
    {
        $clients = $this->archiveService->archived($request);
        $translations = $this->translationService->forClientPage(); // Свой набор переводов

        return Inertia::render('client/Archive', [ // Другой компонент или тот же, но с флагом
            'clients' => ClientResource::collection($clients),
            'translations' => $translations,
            'isArchive' => true, // Флаг, если нужно менять кнопки (например, скрыть "Удалить", показать "Восстановить")
        ]);
    }

    public function softDelete(Client $client)
    {
        $this->clientService->softDelete($client);
        return response()->json(['success' => true, 'message' => __('toast.has_been_deleted'), 'code' => 200]);
    }

    public function bulkSoftDelete(Request $request)
    {
        $count = $this->clientService->bulkSoftDelete($request->input('ids', []));
        return response()->json(
            ['success' => true, 'count' => $count, 'message' => __('toast.move_to_the_basket'), 'code' => 200]
        );
    }

    public function forceDelete(Client $client)
    {
        $this->clientService->forceDelete($client);
        /*$client = Client::withTrashed()->findOrFail($id);
        $extension = explode('/', $client->avatar);
        $avatar = end($extension);
        Storage::disk('public')->delete('/avatars/' . $avatar);
        $client->forceDelete();*/
        return response()->json([
                                    'success' => true,
                                    'message' => 'ID:' . $client->id . ' ' . $client->surname . __('toast.has_been_deleted'),
                                    'code' => 200
                                ]);
    }

    public function bulkForceDelete(Request $request)
    {
        $count = $this->clientService->bulkForceDelete($request->input('ids', []));
        $ids = $request->input('ids', []);

        $clients = Client::withTrashed()->whereIn('id', $ids)->get();

        foreach ($clients as $client) {
            $extension = explode('/', $client->avatar);
            $avatar = end($extension);
            Storage::disk('public')->delete('/avatars/' . $avatar);
        }


        Client::withTrashed()->whereIn('id', $ids)->forceDelete();
        return response()->json([
                                    'success' => true,
                                    'message' => __('toast.has_been_deleted'),
                                    'count' => count($ids)
                                ]);
    }

    public function restore($id)
    {
        $client = Client::onlyTrashed()->findOrFail($id);
        $client->restore();
        return response()->json([
                                    'success' => true,
                                    'message' => 'ID:' . $client->id . ' ' . $client->surname . __('toast.has_been_restored'),
                                    'code' => 200
                                ]);
    }

    public function bulkRestore(Request $request)
    {
        $ids = $request->input('ids', []);
        Client::onlyTrashed()->whereIn('id', $ids)->restore();
        return response()->json([
                                    'success' => true,
                                    'code' => 200,
                                    'message' => __('toast.has_been_restored')
                                ]);
    }

    public function formMeta(): JsonResponse
    {
        try {
            $meta = PhoneMetaAction::getForClient();

            return response()->json(['success' => true, 'data' => $meta]);
        } catch (Exception $e) {
            return response()->json([
                                        'success' => false,
                                        'message' => $e->getMessage(),
                                    ], 400);
        }
    }

    public function getAvailabilitiesForClient(Client $client): JsonResponse
    {
        return response()->json([
                                    'success' => true,
                                    'data' => $this->availabilityService->listByClient($client->id),
                                ]);
    }


}
