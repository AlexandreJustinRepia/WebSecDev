import AuthenticatedLayout from "@/Layouts/AuthenticatedLayout";

export default function Index() {
  return (
    <AuthenticatedLayout>
        <div className="min-h-screen bg-gray-100 p-8">
            <div className="max-w-5xl mx-auto bg-white shadow rounded-xl p-6 space-y-6">
                {/* HEADER */}
                <div className="flex items-center justify-between">
                <h1 className="text-2xl font-bold">Items (Static CRUD)</h1>

                <button className="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    + Add Item
                </button>
                </div>

                {/* FORM (STATIC) */}
                <div className="border rounded-lg p-4 space-y-4 bg-gray-50">
                <h2 className="font-semibold">Item Form</h2>

                <div className="space-y-3">
                    <input
                    className="w-full border p-2 rounded"
                    placeholder="Name"
                    disabled
                    />

                    <textarea
                    className="w-full border p-2 rounded"
                    placeholder="Description"
                    disabled
                    ></textarea>

                    <button className="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700" disabled>
                    Save (disabled)
                    </button>
                </div>
                </div>

                {/* TABLE (STATIC DATA) */}
                <table className="w-full border-collapse">
                <thead>
                    <tr className="bg-gray-200">
                    <th className="border p-2 text-left">Name</th>
                    <th className="border p-2 text-left">Description</th>
                    <th className="border p-2 text-center w-40">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                    <td className="border p-2">Sample Item 1</td>
                    <td className="border p-2">This is a static item.</td>
                    <td className="border p-2 text-center space-x-2">
                        <button className="px-3 py-1 rounded bg-yellow-400 hover:bg-yellow-500" disabled>
                        Edit
                        </button>
                        <button className="px-3 py-1 rounded bg-red-500 text-white hover:bg-red-600" disabled>
                        Delete
                        </button>
                    </td>
                    </tr>

                    <tr>
                    <td className="border p-2">Sample Item 2</td>
                    <td className="border p-2">Another static entry.</td>
                    <td className="border p-2 text-center space-x-2">
                        <button className="px-3 py-1 rounded bg-yellow-400 hover:bg-yellow-500" disabled>
                        Edit
                        </button>
                        <button className="px-3 py-1 rounded bg-red-500 text-white hover:bg-red-600" disabled>
                        Delete
                        </button>
                    </td>
                    </tr>
                </tbody>
                </table>
            </div>
        </div>
    </AuthenticatedLayout>
  );
}
