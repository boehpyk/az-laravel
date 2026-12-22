<?php
/**
 * Class that makes cover images for the Event.
 * Cover file can be uploaded or generated (if not exists)
 * User: programmer
 * Date: 16/06/2019
 * Time: 14:12
 */

namespace App\Files;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;
use App\Event;

class EventFiles
{
    /**
     * @var FormRequest $request
     * Current Request instance
     */
    private $request;

    /**
     * @var Event $event
     * Instance of Event model for which files are uploaded
     */
    private $event;

    /**
     * @var int $max_public_width
     * Max width for event cover used for event page and lists
     */
    private $max_public_width    = 900;

    /**
     * @var int $max_public_height
     * Max height for event cover used for event page and lists
     */
    private $max_public_height   = 600;

    /**
     * @var string $absolute_public_path
     * Path to public cover image in filesystem.
     */
    private $absolute_public_path;

    /**
     * @var string $relative_public_path
     * Path to public cover image relative to storage.
     */
    private $relative_public_path;

    /**
     * @var string
     * Name of cover file. For all bopoks it's 'cover.jpg'
     */
    private $filename;


    /**
     * EventFiles constructor.
     * @param FormRequest $request
     * @param Event $event
     */
    public function __construct(FormRequest $request, Event $event)
    {
        $this->request  = $request;
        $this->event     = $event;
        $this->filename = 'cover.jpg';
        $this->absolute_public_path = storage_path('app/public/EventImages/'.$this->event->id);
        $this->relative_public_path = 'public/EventImages/'.$this->event->id;

    }

    /**
     * @return void
     */
    public function save()
    {
        if ($this->request->hasFile('cover')) {

            // Delete old cover
            if (Storage::exists($this->relative_public_path . '/' . $this->filename)) {
                Storage::delete($this->relative_public_path . '/' . $this->filename);
            }

            $this->request->cover->storeAs($this->relative_public_path, $this->filename);

            // Resize public cover image
            $this->makePublicCover();
        }
    }

    private function makePublicCover()
    {
        ImageManager::usingDriver(Driver::class)
            ->decodePath($this->absolute_public_path . '/' . $this->filename)
            ->coverDown($this->max_public_width, $this->max_public_height)
            ->save();
    }
}
