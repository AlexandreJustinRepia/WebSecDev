// resources/js/Pages/Crud/ItemsTable.jsx
export default function ItemsTable({ items }) {
  return (
    <table className="w-full border-collapse">
      <thead>
        <tr className="bg-gray-200">
          <th className="border p-2 text-left">Name</th>
          <th className="border p-2 text-left">Description</th>
          <th className="border p-2 text-center w-40">Actions</th>
        </tr>
      </thead>
      <tbody>
        {items.map((item) => (
          <tr key={item.id}>
            <td className="border p-2">{item.name}</td>
            <td className="border p-2">{item.description}</td>
            <td className="border p-2 text-center space-x-2">
              <button
                className="px-3 py-1 rounded bg-yellow-400 hover:bg-yellow-500"
                disabled
              >
                Edit
              </button>
              <button
                className="px-3 py-1 rounded bg-red-500 text-white hover:bg-red-600"
                disabled
              >
                Delete
              </button>
            </td>
          </tr>
        ))}
      </tbody>
    </table>
  );
}
