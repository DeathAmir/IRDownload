import fs from 'node:fs'
import path from 'node:path'
import JavaScriptObfuscator from 'javascript-obfuscator'

const root = path.resolve('dist/assets')
if (!fs.existsSync(root)) process.exit(0)

function processDirectory(directory) {
  for (const entry of fs.readdirSync(directory, { withFileTypes: true })) {
    const file = path.join(directory, entry.name)
    if (entry.isDirectory()) processDirectory(file)
    else if (entry.isFile() && entry.name.endsWith('.js')) {
      const source = fs.readFileSync(file, 'utf8')
      const result = JavaScriptObfuscator.obfuscate(source, {
        compact: true,
        simplify: true,
        stringArray: true,
        stringArrayThreshold: 0.65,
        stringArrayEncoding: ['base64'],
        controlFlowFlattening: false,
        deadCodeInjection: false,
        identifierNamesGenerator: 'hexadecimal',
        renameGlobals: false,
        selfDefending: false,
        disableConsoleOutput: false
      })
      fs.writeFileSync(file, result.getObfuscatedCode())
      console.log('Obfuscated:', path.relative('dist', file))
    }
  }
}

processDirectory(root)