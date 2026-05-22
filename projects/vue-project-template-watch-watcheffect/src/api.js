export async function getProducts(search = '', page = 1, limit = 10) {
const res = await fetch(`http://localhost/backend/products.php?search=${search}&page=${page}&limit=${limit}`)
return res.json()
}


export async function addProduct(product) {
await fetch('http://localhost/backend/products.php', {
method: 'POST',
headers: { 'Content-Type': 'application/json' },
body: JSON.stringify(product)
})
}
