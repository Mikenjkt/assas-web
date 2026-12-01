use Illuminate\Support\Facades\Storage;

// Save a test text file in "storage/app/test.txt"
Storage::disk('local')->put('test.txt', 'This is a test file content.');

// OR save into public storage (accessible from the web at /storage/test.txt)
Storage::disk('public')->put('test.txt', 'This is a public test file content.');
