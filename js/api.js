
async function pegar(pokemon) {
    try {
        let res = await fetch(`https://pokeapi.co/api/v2/pokemon/${pokemon.toLowerCase()}`)
        if (!res.ok) return null
        return await res.json()
    } catch (e) {
        console.error("Erro no fetch:", e)
        return null
    }
}

async function carregar(pokemon, imgTag) {
    let dados = await pegar(pokemon)

    if (!imgTag) return

    if (dados) {
        let spriteAnimado = dados?.sprites?.versions?.['generation-v']?.['black-white']?.animated?.front_default
        imgTag.src = spriteAnimado || dados.sprites.front_default

        if (!imgTag.src) {
            imgTag.alt = "Imagem não disponível"
        }
    } else {
        imgTag.alt = "Você não conseguiu pegar esse pokemon 😭"
    }
}

// Pega todos os nomes e imagens correspondentes
let nomes = document.querySelectorAll('.nome')
let imagens = document.querySelectorAll('.poke-img')

nomes.forEach((nome, i) => {
    carregar(nome.innerText, imagens[i])
})